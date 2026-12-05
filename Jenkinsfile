// Pipeline de integracion continua de Atencion Canina (Entregas 2 y 3).
// Etapas: Checkout -> Build -> Test, y un bloque post.
// Las contrasenas NO estan en este archivo: se leen de las credenciales guardadas en Jenkins.
pipeline {
    agent any

    // Se dispara solo: Jenkins revisa GitHub cada 2 minutos y construye si hay commits nuevos.
    triggers {
        pollSCM('H/2 * * * *')
    }

    options {
        skipDefaultCheckout(true)
        timestamps()
        timeout(time: 20, unit: 'MINUTES')
        disableConcurrentBuilds()
        buildDiscarder(logRotator(numToKeepStr: '20'))
    }

    environment {
        // Nombre de proyecto, archivos y puerto propios del pipeline:
        // no chocan con los contenedores que corren en el equipo (puerto 8080).
        COMPOSE_PROJECT_NAME = 'atencion-canina-ci'
        COMPOSE_FILE = 'docker-compose.yml:docker-compose.ci.yml'
        APP_PORT = '8088'
        // Datos que no son secretos
        MYSQL_DATABASE = 'atencioncanina'
        MYSQL_USER = 'canina_user'
        ADMIN_EMAIL = 'admin@atencioncanina.com'
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
                sh 'git log -1 --format="Commit %h de %an: %s"'
                // Mejora de la retroalimentacion de la Entrega 2: cada build etiqueta sus imagenes
                // con su numero de build y su commit, en vez de la etiqueta fija 1.0.
                script {
                    env.COMMIT_CORTO = sh(returnStdout: true, script: 'git rev-parse --short HEAD').trim()
                    env.IMAGE_TAG = "build-${env.BUILD_NUMBER}"
                }
                echo "Las imagenes de este build se etiquetan como ${env.IMAGE_TAG} y commit-${env.COMMIT_CORTO}"
            }
        }

        stage('Build') {
            steps {
                // Crea el .env del pipeline con las credenciales guardadas en Jenkins.
                withCredentials([
                    string(credentialsId: 'mysql-root-password', variable: 'MYSQL_ROOT_PASSWORD'),
                    string(credentialsId: 'mysql-password', variable: 'MYSQL_PASSWORD'),
                    string(credentialsId: 'admin-password', variable: 'ADMIN_PASSWORD')
                ]) {
                    sh '''
                        umask 077
                        {
                          echo "MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD"
                          echo "MYSQL_DATABASE=$MYSQL_DATABASE"
                          echo "MYSQL_USER=$MYSQL_USER"
                          echo "MYSQL_PASSWORD=$MYSQL_PASSWORD"
                          echo "ADMIN_EMAIL=$ADMIN_EMAIL"
                          echo "ADMIN_PASSWORD=$ADMIN_PASSWORD"
                        } > .env
                    '''
                }
                sh 'docker compose config --quiet'
                // Construye las imagenes de los DOS servicios: app (PHP) y db (MySQL)
                sh 'docker compose build'
                // Segunda etiqueta: el commit que genero la imagen
                sh '''
                    for servicio in app db; do
                      docker tag "atencion-canina-$servicio:$IMAGE_TAG" "atencion-canina-$servicio:commit-$COMMIT_CORTO"
                    done
                    docker image ls --filter reference='atencion-canina-*' --format 'table {{.Repository}}:{{.Tag}}\t{{.ID}}\t{{.CreatedSince}}' | head -n 9
                    docker image inspect "atencion-canina-app:$IMAGE_TAG" --format 'Etiquetas internas de la imagen: {{json .Config.Labels}}'
                '''
            }
        }

        stage('Test') {
            steps {
                // Prueba 1: sintaxis de todos los archivos PHP dentro de la imagen construida
                sh '''
                    docker run --rm --entrypoint sh "atencion-canina-app:$IMAGE_TAG" -c \
                      'for f in /var/www/html/*.php /usr/local/bin/crear-admin.php; do php -l "$f" || exit 1; done'
                '''
                // Prueba 2: levanta los dos contenedores y espera a que esten sanos
                sh 'docker compose up -d --wait --wait-timeout 180'
                // Prueba 3: comunicacion por el nombre del servicio, con ida y vuelta en MySQL
                sh 'bash scripts/prueba-ci.sh'
            }
        }
    }

    post {
        success {
            echo "BUILD EXITOSO: imagenes ${env.IMAGE_TAG} (commit ${env.COMMIT_CORTO}) construidas y los contenedores se comunican por el nombre del servicio db."
        }
        failure {
            echo 'BUILD FALLIDO: revisa la etapa en rojo. Registros de los contenedores:'
            sh 'docker compose ps -a || true'
            sh 'docker compose logs --tail 40 || true'
        }
        cleanup {
            // Siempre deja el equipo limpio y borra el .env con las claves
            sh 'docker compose down -v --remove-orphans || true'
            sh 'rm -f .env'
        }
    }
}
