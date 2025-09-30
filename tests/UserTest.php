<?php

use PHPUnit\Framework\TestCase;

use Controller\UserController;

use Model\User;

class UserTest extends TestCase{

   private $userController;
   private $mockUserModel;

   public function setUp(): void{ 
    $this->mockUserModel = $this->createMock(User::class);

    $this->userController = new UserController($this->mockUserModel);


  

}
  #[\PHPUnit\Framework\Attributes\Test]
  public function it_should_be_able_to_create_user(): void{
    
    $user = $this->userController->createUser('Henrique Macedo da Silva', 'macedohenrique432@gmail.com', '123456');

    $this->assertTrue($userResult);
  }
  #[\PHPUnit\Attributes\Test]
  public function it_should_be_able_to_sign_in(){

  $this->mockUserModel->method('getUserByEmail')->willReturn([
        'id' => 1,
        'user_fullname' => 'Henrique Macedo da Silva',
        'email' => 'macedohenrique432@gmail.com',
        "password" => password_hash('123456', PASSWORD_DEFAULT),
    ]);
    
  }
}

