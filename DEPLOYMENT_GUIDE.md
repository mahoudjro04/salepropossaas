# Guide de déploiement en ligne pour Laravel

## Étape 1: Choisir un hébergement
- Recommandation: DigitalOcean (VPS Ubuntu 22.04, 1GB RAM minimum).
- Créez un compte sur digitalocean.com.
- Créez un Droplet avec Ubuntu 22.04, PHP 8.2, MySQL.

## Étape 2: Configurer le serveur
Connectez-vous via SSH:
```
ssh root@your_server_ip
```
Installez les dépendances:
```
sudo apt update
sudo apt install php8.2 php8.2-cli php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd php8.2-intl php8.2-bcmath unzip curl
sudo apt install mysql-server
sudo apt install nginx
sudo apt install composer
sudo apt install nodejs npm
```

## Étape 3: Uploader les fichiers
Clonez le repo (si Git) ou uploadez via SFTP:
```
git clone https://github.com/your-repo.git /var/www/html
cd /var/www/html
```

## Étape 4: Configurer .env
Copiez .env.example vers .env et éditez:
```
cp .env.example .env
nano .env
```
Modifiez:
- APP_ENV=production
- APP_DEBUG=false
- APP_URL=https://yourdomain.com
- DB_HOST=localhost
- DB_DATABASE=your_db
- DB_USERNAME=your_user
- DB_PASSWORD=your_pass
- Autres clés API si nécessaire

## Étape 5: Installer dépendances
```
composer install --no-dev --optimize-autoloader
npm install
npm run prod
```

## Étape 6: Configurer DB
Créez la DB:
```
mysql -u root -p
CREATE DATABASE your_db;
CREATE USER 'your_user'@'localhost' IDENTIFIED BY 'your_pass';
GRANT ALL ON your_db.* TO 'your_user'@'localhost';
EXIT;
```
Puis:
```
php artisan migrate
php artisan db:seed
```

## Étape 7: Configurer Nginx
Créez un site:
```
sudo nano /etc/nginx/sites-available/laravel
```
Contenu:
```
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/html/public;
    index index.php index.html index.htm;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    }

    location ~ /\.ht {
        deny all;
    }
}
```
Activez:
```
sudo ln -s /etc/nginx/sites-available/laravel /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

## Étape 8: Finaliser
- Ajoutez un domaine pointant vers l'IP.
- Installez SSL: `sudo apt install certbot python3-certbot-nginx; sudo certbot --nginx`
- Testez: `php artisan config:cache; php artisan route:cache; php artisan view:cache`
- Vérifiez l'app sur le domaine.</content>
<parameter name="filePath">c:\Users\Armand Mahoudjro\Downloads\20251003055446\DEPLOYMENT_GUIDE.md