<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProductAccessGroup extends \Google\Model
{
  
  public $description;
  
  public $displayName;
  
  public $id;
  protected $principalType = GoogleCloudDataplexV1DataProductPrincipal::class;
  protected $principalDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPrincipal(GoogleCloudDataplexV1DataProductPrincipal $principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
}


class_alias(GoogleCloudDataplexV1DataProductAccessGroup::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProductAccessGroup');
