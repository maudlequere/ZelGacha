# ZelGacha
## Structure 
public/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── img/
│   └── js/
└── index.php

src/
├── controllers/
│   ├── AdminController.php
│   ├── BoosterController.php
│   ├── CardController.php
│   ├── CollectionController.php
│   └── UserController.php
├── models/
│   ├── BoosterModel.php
│   ├── CardModel.php
│   ├── CollectionModel.php
│   └── UserModel.php
├── utils/
│   ├── Database.php
│   └── ViewRenderer.php
└── views/
    ├── admin/
    │   ├── admin_home.php
    │   ├── card_management.php
    │   └── user_management.php
    ├── authentification/
    │   └── login.php
    ├── booster/
    │   ├── booster_open.php
    │   └── boosters.php
    ├── card/
    │   └── card_list.php
    ├── collection.php
    ├── home.php
    └── layout.php