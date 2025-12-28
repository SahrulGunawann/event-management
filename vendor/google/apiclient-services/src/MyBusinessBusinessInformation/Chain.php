<?php


namespace Google\Service\MyBusinessBusinessInformation;

class Chain extends \Google\Collection
{
  protected $collection_key = 'websites';
  protected $chainNamesType = ChainName::class;
  protected $chainNamesDataType = 'array';
  
  public $locationCount;
  
  public $name;
  protected $websitesType = ChainUri::class;
  protected $websitesDataType = 'array';

  
  public function setChainNames($chainNames)
  {
    $this->chainNames = $chainNames;
  }
  
  public function getChainNames()
  {
    return $this->chainNames;
  }
  
  public function setLocationCount($locationCount)
  {
    $this->locationCount = $locationCount;
  }
  
  public function getLocationCount()
  {
    return $this->locationCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWebsites($websites)
  {
    $this->websites = $websites;
  }
  
  public function getWebsites()
  {
    return $this->websites;
  }
}


class_alias(Chain::class, 'Google_Service_MyBusinessBusinessInformation_Chain');
