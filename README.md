# Crypto wallet

![Blockchain](https://img.shields.io/badge/Blockchain-Simulated-black?style=for-the-badge&logo=bitcoin)
![P2P](https://img.shields.io/badge/P2P-Transfers-blue?style=for-the-badge)
![Security](https://img.shields.io/badge/Hash-SHA256-orange?style=for-the-badge)
![CriptoWalet](https://img.shields.io/badge/CriptoWalet-DeFi_P2P-0ea5e9?style=for-the-badge&logo=ethereum&logoColor=white)

## О проекте 


Система не доделана, оставлена на потом 









Crypto Wallet P2P — это веб-приложение криптовалютного кошелька с возможностью перевода средств между пользователями внутри системы.

Пользователи могут:
- создавать аккаунты;
- открывать внутренние кошельки;
- хранить баланс;
- выполнять P2P-переводы;
- просматривать историю транзакций.

Все операции фиксируются в виде блокчейн-подобной структуры, где каждый новый блок содержит хеш предыдущего. Это обеспечивает целостность данных и невозможность изменения истории переводов.

## Архитектура 

Система реализует модель внутреннего реестра транзакций:

- Транзакции объединяются в блоки  
- Каждый блок содержит:
  - список операций
  - временную метку
  - хеш предыдущего блока
- Блоки формируют последовательную цепочку  
- Любая попытка изменения данных нарушает целостность цепи

Проект предназначен для изучения:
- принципов работы блокчейна  
- механизмов хеширования  
- валидации транзакций  
- построения P2P-систем 


## Установка

docker compose up -d



Установка 
```bash
composer insstall
npm install
npm run build
php artisan migrate
```

Тестовые данные
```bash
docker compose run artisan db:seed
```

Пользователь 1 Логин - User1@example.com Пароль - User1@example.com
Пользовталеь 2 Логин - User2@example.com Пароль - User2@example.com