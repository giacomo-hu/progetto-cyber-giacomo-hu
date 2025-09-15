#!/bin/bash

# Imposta la rotta e il numero di richieste
ROTTA="http://cyber.blog:8000"
NUM_RICHIESTE=100

# Contatore per codici di risposta
declare -A STATUS_COUNT

echo "Inizio invio di $NUM_RICHIESTE richieste a $ROTTA..."

for ((i=1; i<=NUM_RICHIESTE; i++)); do
  STATUS=$(curl -s -o /dev/null -w "%{http_code}" "$ROTTA")
  STATUS_COUNT[$STATUS]=$((STATUS_COUNT[$STATUS]+1))
  echo "[$i] Status: $STATUS"
done

echo -e "\n📊 Statistiche finali:"
for CODE in "${!STATUS_COUNT[@]}"; do
  echo "HTTP $CODE: ${STATUS_COUNT[$CODE]} volte"
done