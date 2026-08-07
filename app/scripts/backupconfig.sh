#!/bin/bash

USERNAME="$2"
SERVER="$3"
APP_PATH="$4"

# Change the path to log errors
SCRIPT_PATH="$APP_PATH/storage/logs"

BACKUP_LOGS() {
    local log_level="$1"
    local log_message="$2"
    local timestamp=$(date +"%Y-%m-%d %T")
    echo "[$timestamp] [$log_level] $log_message" >> "$SCRIPT_PATH/backup_config.log"
}

BACKUP_LOGS "INFO" "-------------------------Script running for backup config-------------------------"

# Function to create the directory if it doesn't exist
create_directory() {
    local DIRECTORY="$1"

    if [ ! -d "$DIRECTORY" ]; then
        BACKUP_LOGS "INFO" "Directory $DIRECTORY does not exist. Creating it..."
        mkdir -p -m 777 "$DIRECTORY"

        if [ $? -ne 0 ]; then
            BACKUP_LOGS "ERROR" "Failed to create directory $DIRECTORY. Exiting..."
            exit 1
        fi
    fi
}

# Function to validate the .gd folder and credentials.json
validate_gd_folder() {
    local GD_DIR="$1/.gd"
    local CREDENTIALS_FILE="$GD_DIR/credentials.json"

    if [ ! -d "$GD_DIR" ]; then
        BACKUP_LOGS "ERROR" "Error: $GD_DIR folder does not exist. Validation failed."
        return 1
    fi

    if [ ! -f "$CREDENTIALS_FILE" ]; then
        BACKUP_LOGS "ERROR" "Error: credentials.json file does not exist in $GD_DIR. Validation failed."
        return 1
    fi

    # Check for the refresh_token in the credentials.json file
    if grep -q '"refresh_token"' "$CREDENTIALS_FILE"; then
        BACKUP_LOGS "SUCCESS" "Credentials.json file contain a refresh_token at $CREDENTIALS_FILE. Validation success."
        return 0
    else
        BACKUP_LOGS "ERROR" "Credentials.json file does not contain a refresh_token at $CREDENTIALS_FILE. Validation failed."
        return 1
    fi
}

# this request is currently not in used may work in future
if [ "$1" == "drive_init" ]; then
    # Define the directory path
    DIRECTORY="/GDrive/$SERVER/$USERNAME"

    # Create directory if it doesn't exist
    create_directory "$DIRECTORY"

    # Change to the directory
    cd "$DIRECTORY" || { BACKUP_LOGS "FAILED" "Failed to change to directory [$DIRECTORY]"; exit 1; }

    # Run the init command and capture the output
    INIT_OUTPUT=$(/opt/drive2.O init 2>> "$SCRIPT_PATH/drive_init_err.log")

    # Extract the authorization URL from the init output
    AUTH_URL=$(echo "$INIT_OUTPUT" | grep -oP 'https://accounts.google.com/o/oauth2/auth\?[^ ]+')

    # Only log the authorization URL if available
    if [ -n "$AUTH_URL" ]; then
        rm -r "$DIRECTORY"
        echo "$AUTH_URL"
    else
        BACKUP_LOGS "ERROR" "Error: Authorization URL not found during drive initialization."
        exit 1
    fi

elif [ "$1" == "drive_code" ]; then
    AUTH_CODE="$5"
    BACKUP_LOGS "INFO" "Request found for google drive code to configure"
    if [ -z "$AUTH_CODE" ]; then
        BACKUP_LOGS "ERROR" "Authorization code is missing. Please provide it as the fifth argument."
        echo "error"
        exit 1
    fi

    # Define the directory path
    DIRECTORY="/GDrive/$SERVER/$USERNAME"

    BACKUP_LOGS "INFO" "Parameter drive_code username-[$USERNAME] server_ip-[$SERVER] app_path-[$APP_PATH] Auth_code-[$AUTH_CODE]"
    # Create directory if it doesn't exist
    create_directory "$DIRECTORY"

    # Change to the directory
    cd "$DIRECTORY" || {  BACKUP_LOGS "FAILED" "Failed to change to directory [$DIRECTORY]"; echo "error"; exit 1; }

    OUTPUT=$(/usr/bin/expect <<EOF | grep "success"
    spawn /opt/drive2.O init
    send -- "$AUTH_CODE\r"
    expect eof
EOF
)
    # Validate the .gd folder and credentials.json file
    validate_gd_folder "$DIRECTORY"
    if [ $? -eq 0 ]; then
        BACKUP_LOGS "SUCCESS" "script returning [true] for $USERNAME"
        echo true
    else
        BACKUP_LOGS "ERROR" "script returning [false] for $USERNAME"
        echo false
    fi
fi

BACKUP_LOGS "INFO" "-------------------------Script ended for backup config-------------------------"
