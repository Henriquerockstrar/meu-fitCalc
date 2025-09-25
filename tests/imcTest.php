<?php


use PHPUnit\Framework\TestCase;


class ImcTest extends TestCase{

    private $imcController;
    protected function setUp(): void {
        $this->imcController = new ImcController();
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

}

#[\PHPUnit\Framework\Attributes\Test]
public function it_should_be_able_to_calculate_bmi_with_null_or_empty_inputs() {

}

#[\PHPUnit\Framework\Attributes\Test]
public function it_should_be_able_to_get_an_bmi_range() {

}
#[\PHPUnit\Framework\Attributes\Test]
public function it_should_be_able_to_save_bmi() {

}

}



?>