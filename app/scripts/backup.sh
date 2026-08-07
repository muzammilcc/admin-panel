#!/bin/bash
if [ "$#" -ne 6 ]; then
    echo "Usage: $0 <SERVER_IP> <COMPANY_NAME>"
    exit 1
fi

SERVER_IP="$1"
COMPANY_NAME="$2"
COMPANY_DIR="$3"
ADMINNAME="$4"
TOC_URL="$5"
APP_PATH="$6"
SCRIPT_PATH="$APP_PATH/storage/logs"

BACKUP_LOGS() {
    local log_level="$1"
    local log_message="$2"
    local timestamp=$(date +"%Y-%m-%d %T")
    echo "[$timestamp] [$log_level] $log_message" >> "$SCRIPT_PATH/backup.log"
}

BACKUP_LOGS "INFO" "-------------------------Script running for backup data-------------------------"

USERNAME="Administrator"
PASSWORD=$(mysql -N -h sugamregister.tallycloud.in -u sugam -pSugam@123 -D sugam_resgistration -e "SELECT win_pass FROM win_detail WHERE id = 1;")

MOUNT_POINT="/mnt/${SERVER_IP}/${COMPANY_NAME}"

BACKUP_LOGS "INFO" "Params {$SERVER_IP}-{$COMPANY_NAME}-$(whoami)-{$COMPANY_DIR}-{$ADMINNAME}-{$TOC_URL}";
GD_LOCATION="/GDrive/$SERVER_IP/$ADMINNAME/.gd"

if [ ! -d $GD_LOCATION ]; then
    BACKUP_LOGS "ERROR" "Directory does not exist: $GD_LOCATION for companyname $COMPANY_NAME. Exiting....."
    exit 1
fi

if [ ! -d "$MOUNT_POINT" ]; then
    sudo mkdir -p -m 777 "$MOUNT_POINT"
    if [ $? -eq 0 ]; then
        BACKUP_LOGS "SUCCESS" "Created mount point directory: $MOUNT_POINT."
    else
        BACKUP_LOGS "ERROR" "failed to create mount point directory: $MOUNT_POINT."
    fi
fi

sudo umount $MOUNT_POINT >> /dev/null 2>&1

sudo mount -t cifs //$SERVER_IP/BackupDrive $MOUNT_POINT -o username=$USERNAME,password=$PASSWORD >> /dev/null 2>&1

if mountpoint -q "$MOUNT_POINT"; then
    BACKUP_LOGS "SUCCESS" "Successfully mounted $COMPANY_NAME at $MOUNT_POINT."
else
    BACKUP_LOGS "ERROR" "Failed to mount $COMPANY_NAME."
    exit 1
fi

send_backup=$(cd $MOUNT_POINT/$COMPANY_NAME && sudo cp -r $GD_LOCATION $MOUNT_POINT/$COMPANY_NAME )
if [ $? -eq 0 ]; then
    BACKUP_LOGS "SUCCESS" "Gd folder copied successfully. Proceeding with the send backup to google drive steps."

    IFS=$'\n' eval sudo /opt/drive2.O push --no-prompt --fix-clashes -ignore-conflict -recursive -upload-chunk-size 3072 $MOUNT_POINT/$COMPANY_NAME/*
    if [ $? -eq 0 ]; then
        BACKUP_LOGS "SUCCESS" "Backup sent to Google Drive successfully."
    else
        BACKUP_LOGS "ERROR" "Backup failed to send.."
    fi
else
    BACKUP_LOGS "ERROR" "Gd folder failed to copy. Aborting."
fi

sudo umount $MOUNT_POINT >> /dev/null 2>&1
if [ $? -eq 0 ]; then
    BACKUP_LOGS "SUCCESS" "Unmounted $MOUNT_POINT."
else
    BACKUP_LOGS "ERROR" "failed to Unmounted $MOUNT_POINT."
fi

BACKUP_LOGS "INFO" "-------------------------Script Ended for backup data-------------------------"
