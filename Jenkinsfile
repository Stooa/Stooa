#!groovy

PROJECT_NAME = env.JOB_NAME.replace('/' + env.JOB_BASE_NAME, '')

PREPRODUCTION_JOB = '/Stooa Deploy Preproduction'

pipeline {
    agent { label 'stooa' }

    options {
        buildDiscarder(logRotator(numToKeepStr: '5'))
        disableConcurrentBuilds()
        disableResume()
    }

    environment {
        CLEAN_BRANCH_NAME = env.BRANCH_NAME.replace('/', '-')
        DOCKER_BUILDKIT = 1
        SHORT_COMMIT = "${GIT_COMMIT[0..7]}"
        STOOA_REGISTRY_URL = credentials('stooa-registry-url')
        STOOA_REGISTRY_AUTH = credentials('stooa-registry-auth')
        STOOA_SLACK_CHANNEL = credentials('stooa-slack-channel')
    }

    stages {
        stage('Build and push') {
            steps {
                script {
                    def backendFpm = docker.build('stooa/backend-fpm', '--target fpm ./backend')
                    def backendNginx = docker.build('stooa/backend-nginx', '--target nginx ./backend')
                    def frontendNext = docker.build('stooa/frontend-next', '--target next ./frontend')
                    def frontendNginx = docker.build('stooa/frontend-nginx', '--target nginx ./frontend')
                    def jitsiNginx = docker.build('stooa/jitsi-nginx', '--target nginx ./jitsi')

                    docker.withRegistry("https://${env.STOOA_REGISTRY_URL}", env.STOOA_REGISTRY_AUTH) {
                        backendFpm.push("sha-${SHORT_COMMIT}")
                        backendFpm.push(CLEAN_BRANCH_NAME)

                        backendNginx.push("sha-${SHORT_COMMIT}")
                        backendNginx.push(CLEAN_BRANCH_NAME)

                        frontendNext.push("sha-${SHORT_COMMIT}")
                        frontendNext.push(CLEAN_BRANCH_NAME)

                        frontendNginx.push("sha-${SHORT_COMMIT}")
                        frontendNginx.push(CLEAN_BRANCH_NAME)

                        jitsiNginx.push("sha-${SHORT_COMMIT}")
                        jitsiNginx.push(CLEAN_BRANCH_NAME)
                    }
                }
            }
        }

        stage('Deploy to preproduction') {
            when { branch 'main' }

            steps {
                build(
                    job: PREPRODUCTION_JOB,
                    wait: false,
                    parameters: [string(name: 'IMAGE_TAG', value: "sha-${SHORT_COMMIT}")]
                )
            }
        }
    }

    post {
        always { cleanWs() }
        fixed { slackSend(channel: env.STOOA_SLACK_CHANNEL, color: 'good', message: "Fixed - ${PROJECT_NAME} - ${env.BUILD_DISPLAY_NAME} (<${env.BUILD_URL}|Open>)\nsha-${SHORT_COMMIT}") }
        failure { slackSend(channel: env.STOOA_SLACK_CHANNEL, color: 'danger', message: "Failed - ${PROJECT_NAME} - ${env.BUILD_DISPLAY_NAME} (<${env.BUILD_URL}|Open>)\nsha-${SHORT_COMMIT}") }
    }
}
