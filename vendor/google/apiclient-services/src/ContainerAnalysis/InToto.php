<?php


namespace Google\Service\ContainerAnalysis;

class InToto extends \Google\Collection
{
  protected $collection_key = 'signingKeys';
  public $expectedCommand;
  protected $expectedMaterialsType = ArtifactRule::class;
  protected $expectedMaterialsDataType = 'array';
  protected $expectedProductsType = ArtifactRule::class;
  protected $expectedProductsDataType = 'array';
  protected $signingKeysType = SigningKey::class;
  protected $signingKeysDataType = 'array';
  public $stepName;
  public $threshold;

  public function setExpectedCommand($expectedCommand)
  {
    $this->expectedCommand = $expectedCommand;
  }
  public function getExpectedCommand()
  {
    return $this->expectedCommand;
  }
  
  public function setExpectedMaterials($expectedMaterials)
  {
    $this->expectedMaterials = $expectedMaterials;
  }
  
  public function getExpectedMaterials()
  {
    return $this->expectedMaterials;
  }
  
  public function setExpectedProducts($expectedProducts)
  {
    $this->expectedProducts = $expectedProducts;
  }
  
  public function getExpectedProducts()
  {
    return $this->expectedProducts;
  }
  
  public function setSigningKeys($signingKeys)
  {
    $this->signingKeys = $signingKeys;
  }
  
  public function getSigningKeys()
  {
    return $this->signingKeys;
  }
  public function setStepName($stepName)
  {
    $this->stepName = $stepName;
  }
  public function getStepName()
  {
    return $this->stepName;
  }
  public function setThreshold($threshold)
  {
    $this->threshold = $threshold;
  }
  public function getThreshold()
  {
    return $this->threshold;
  }
}


class_alias(InToto::class, 'Google_Service_ContainerAnalysis_InToto');
