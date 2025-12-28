<?php


namespace Google\Service\ContainerAnalysis;

class Publisher extends \Google\Model
{
  
  public $issuingAuthority;
  
  public $name;
  
  public $publisherNamespace;

  
  public function setIssuingAuthority($issuingAuthority)
  {
    $this->issuingAuthority = $issuingAuthority;
  }
  
  public function getIssuingAuthority()
  {
    return $this->issuingAuthority;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublisherNamespace($publisherNamespace)
  {
    $this->publisherNamespace = $publisherNamespace;
  }
  
  public function getPublisherNamespace()
  {
    return $this->publisherNamespace;
  }
}


class_alias(Publisher::class, 'Google_Service_ContainerAnalysis_Publisher');
