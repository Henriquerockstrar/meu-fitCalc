<?php


use PHPUnit\Framework\TestCase;

use Model\Imcs;

class ImcTest extends TestCase{

    private $imcController;

    //FAKE DO BANCO DE DADOS
    private $mockImcModel;
    protected function setUp(): void {
        // CRIO O FAKE DO BANCO DE DADOS
        $this->mockImcModel = $this-> createMock(Imcs::class);

        //PASSO ESSE FAKE PARA O CONTROLLER, ASSIM ME PERMITE UTILIZAR
        //AS MESMAS FUNCIONALIDADES, SÓ QUE SEM MODIFICAR O BANCO DE DADOS REAL
        $this->imcController = new ImcController($this->mockImcModel);
     }

#[\PHPUnit\Framework\Attributes\Test]
public function it_should_be_able_to_calculate_bmi(){
        $weight = 68; 
        $height = 1.65; 
       $imcResult = $this->imcController->calculateImc($weight, $height);


        $this->assertArrayHasKey('imc', '$imcResult');
        $this->assertArrayHasKey('BMIrange', '$imcResult');

        $this->assertEquals(24.09, $imcResult['imc']);
        $this->assertEquals('Peso normal', $imcResult['BMIrange']);
    }



    #[\PHPUnit\Framework\Attributes\Test]
public function it_should_be_able_to_calculate_bmi_with_invalid_inputs() {
    // Teste ainda não implementado
}

#[\PHPUnit\Framework\Attributes\Test]
public function it_should_be_able_to_calculate_bmi_with_null_or_empty_inputs() {

}

#[\PHPUnit\Framework\Attributes\Test]
public function it_should_be_able_to_get_an_bmi_range() {
    $weight = 68;
    $height = 1.68;

    $imcResult = $this->imcController->calculateImc($weight, $height);

    $this->assertStringNotContainsString('O peso e a altura devem conter valores positivos', '');
    $this->assertStringNotContainsString('Por favor, informe', '');

}
#[\PHPUnit\Framework\Attributes\Test]
public function it_should_be_able_to_save_bmi() {
    $imcResult = $this->imcController->calculateImc(68, 1.68);

 
    $this->assertStringNotContainsString("Por favor, informe peso e altura para obter o seu IMMC.", $imcResult['BMIrange']);
    
    $this->mockImcModel->expects($this->once())->method('createImc')->with($this->equalTo(68), $this->equalTo(1.68)) ->willReturn(true);   

    $result = $this->imcController->saveIMC(68, 1.68, $imcResult['imc']);

    $this->assertTrue($result);
}


  #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_underweight_for_bmi()
    {
        $weight = 50;
        $height = 1.75; // IMC ≈ 16.3 'Baixo peso
    }
    #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_overweight_for_bmi()
    {
        $weight = 85;
        $height = 1.70; // IMC ≈ 29.4 'Sobrepeso'
    }
    #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_obesity_grade_one_for_bmi()
    {
        $weight = 95;
        $height = 1.70; // IMC ≈ 32.9 'Obesidade grau I'
    }
    #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_obesity_grade_two_for_bmi()
    {
        $weight = 110;
        $height = 1.75;
        // IMC ≈ 35.9 'Obesidade grau II'
    }
    #[\PHPUnit\Framework\Attributes\Test]
    public function it_returns_obesity_grade_three_for_bmi()
    {
        $weight = 130;
        $height = 1.70;
        // IMC ≈ 45.0 'Obesidade grau III'
    }
}




?>