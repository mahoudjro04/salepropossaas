# Déploiement simple sur Dokku

## Étapes :

1. **Ajouter le remote Dokku :**
```bash
git remote add dokku dokku@78.138.58.173:salepropossaas
```

2. **Déployer :**
```bash
git add .
git commit -m "Deploy to Dokku"
git push dokku main
```

3. **Après le premier déploiement, configurer sur le serveur :**
```bash
ssh root@78.138.58.173

# Configurer les variables d'environnement
dokku config:set salepropossaas \
  APP_KEY="base64:$(openssl rand -base64 32)" \
  APP_ENV=production \
  APP_DEBUG=false \
  APP_URL=https://h4-services.online

# Si besoin d'une base de données MySQL
dokku plugin:install https://github.com/dokku/dokku-mysql.git mysql
dokku mysql:create salepropossaas-db
dokku mysql:link salepropossaas-db salepropossaas

# Exécuter les migrations
dokku run salepropossaas php artisan migrate --force
dokku run salepropossaas php artisan storage:link
```

C'est tout ! L'app sera accessible sur https://h4-services.online