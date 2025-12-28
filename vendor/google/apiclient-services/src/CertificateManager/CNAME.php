<?php


namespace Google\Service\CertificateManager;

class CNAME extends \Google\Collection
{
  protected $collection_key = 'resolvedData';
  
  public $expectedData;
  
  public $name;
  
  public $resolvedData;

  
  public function setExpectedData($expectedData)
  {
    $this->expectedData = $expectedData;
  }
  
  public function getExpectedData()
  {
    return $this->expectedData;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResolvedData($resolvedData)
  {
    $this->resolvedData = $resolvedData;
  }
  
  public function getResolvedData()
  {
    return $this->resolvedData;
  }
}


class_alias(CNAME::class, 'Google_Service_CertificateManager_CNAME');
