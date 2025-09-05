#!/bin/bash

echo "========================================"
echo "  Keshav SIP Voicemail Server"
echo "========================================"
echo "  Author: Savita Rani"
echo "  Email:  kdkaushik@gmail.com"
echo "  Web:    https://voipbuilder.com"
echo "========================================"
echo

# Create directories if they don't exist
mkdir -p recordings sounds

echo "Starting SIP Voicemail Server..."
echo
echo "Server will listen on:"
echo "  SIP: UDP port 5060"
echo "  RTP: UDP port 10000+"
echo
echo "Press Ctrl+C to stop the server"
echo

php server.php

echo
echo "Server stopped."