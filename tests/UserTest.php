
<?php

use PHPUnit\Framework\TestCase;

use Controller\UserController;

use Model\User;

class UserTest extends TestCase
{
    private $userController;
    private $mockUserModel;

    public function setUp(): void
    {
        $this->mockUserModel = $this->createMock(User::class);

        $this->userController = new UserController($this->mockUserModel);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_be_able_to_create_user() {

        $this->mockUserModel->method('registerUser')->willReturn(true);

        $userResult = $this->userController->createUser('Henrique Macedo', 'henrique@example.com', '123456');

        $this->assertTrue($userResult);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_be_able_to_sign_in() {
        $this->mockUserModel->method('getUserByEmail')->willReturn([
            "id" => 1,
            "user_fullname" => "Henrique Macedo",
            "email" => "henrique@example.com",
            "password" => password_hash("123456", PASSWORD_DEFAULT)
        ]);

        $userResult = $this->userController->login("henrique@example.com", "123456");

        $this->assertTrue($userResult);

        $this->assertEquals(1, $_SESSION['id']);
        $this->assertEquals('Henrique Macedo', $_SESSION['user_fullname']);
        $this->assertEquals('henrique@example.com', $_SESSION['email']);
    }


    #[\PHPUnit\Framework\Attributes\Test]
    public function it_shouldnt_login_with_invalid_credentials() {
      $this->mockUserModel->method('getUserByEmail')->willReturn([
            "id" => 1,
            "user_fullname" => "Henrique Macedo",
            "email" => "henrique@example.com",
            "password" => password_hash("123456", PASSWORD_DEFAULT)
        ]);

        $userResult = $this->userController->login('macedohenrique322@gmail.com', '12345');

        $this->assertFalse($userResult);
    }
    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_be_able_to_check_user_by_email(){
       $this->mockUserModel->method('getUserByEmail')->willReturn([
            "id" => 1,
            "user_fullname" => "Henrique Macedo",
            "email" => "henrique@example.com",
            "password" => '$2y$10$vVzkgY5Vr8Uwsqm3gYBIw.DaDUjRh6ttx3bZbXAiN8FO09MCdXHHS'
        ]);
        $userResult = $this->userController->checkUserByEmail('henrique@example.com');

        $this->assertNotNull($userResult);

        $this->assertEquals('henrique@example.com', $userResult['email']);

        
    }
    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_verify_if_is_logged_in(){
     $_SESSION['id'] = 1;
     
     $userResult = $this->userController->isLoggedIn();

     $this->assertTrue($userResult);
    }
}

?>