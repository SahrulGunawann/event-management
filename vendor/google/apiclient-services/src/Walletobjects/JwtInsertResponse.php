<?php


namespace Google\Service\Walletobjects;

class JwtInsertResponse extends \Google\Model
{
  protected $resourcesType = Resources::class;
  protected $resourcesDataType = '';
  
  public $saveUri;

  
  public function setResources(Resources $resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setSaveUri($saveUri)
  {
    $this->saveUri = $saveUri;
  }
  
  public function getSaveUri()
  {
    return $this->saveUri;
  }
}


class_alias(JwtInsertResponse::class, 'Google_Service_Walletobjects_JwtInsertResponse');
