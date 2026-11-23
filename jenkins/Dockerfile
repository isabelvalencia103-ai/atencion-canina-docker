# Servidor Jenkins para el pipeline de Atencion Canina.
# Basado en la imagen oficial LTS con Java 21 (la que exigen las versiones LTS actuales).
FROM jenkins/jenkins:lts-jdk21

# Cliente de Docker y plugin de Docker Compose, copiados de la imagen oficial docker:cli.
# Jenkins los usa para construir y levantar los contenedores a traves del socket de Docker del equipo.
USER root
COPY --from=docker:cli /usr/local/bin/docker /usr/local/bin/docker
COPY --from=docker:cli /usr/local/libexec/docker/cli-plugins/docker-compose /usr/local/libexec/docker/cli-plugins/docker-compose
COPY --from=docker:cli /usr/local/libexec/docker/cli-plugins/docker-buildx /usr/local/libexec/docker/cli-plugins/docker-buildx
USER jenkins

# Plugins: Git/GitHub, Pipeline, Docker Pipeline, credenciales, vistas de etapas y configuracion como codigo
COPY plugins.txt /usr/share/jenkins/ref/plugins.txt
RUN jenkins-plugin-cli --plugin-file /usr/share/jenkins/ref/plugins.txt

# Configuracion como codigo (JCasC): usuario administrador, credenciales y job del pipeline
COPY jenkins.yaml /var/jenkins_casc/jenkins.yaml
ENV CASC_JENKINS_CONFIG=/var/jenkins_casc/jenkins.yaml

# Sin asistente de instalacion: todo lo configura jenkins.yaml
ENV JAVA_OPTS="-Djenkins.install.runSetupWizard=false"
