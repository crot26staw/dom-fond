ARG BASE_IMAGE=wordpress:7.1-php8.3-apache
FROM ${BASE_IMAGE}

# Container releases can lag behind their distribution's security repositories.
ARG RUNTIME_USER=root
USER root
RUN if command -v apk >/dev/null; then \
        apk --no-cache upgrade; \
    else \
        apt-get update && DEBIAN_FRONTEND=noninteractive apt-get -y --no-install-recommends upgrade \
        && rm -rf /var/lib/apt/lists/*; \
    fi
USER ${RUNTIME_USER}
