<?php


namespace Google\Service\Walletobjects;

class PrivateUri extends \Google\Model
{
  protected $descriptionType = LocalizedString::class;
  protected $descriptionDataType = '';
  
  public $uri;

  
  public function setDescription(LocalizedString $description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(PrivateUri::class, 'Google_Service_Walletobjects_PrivateUri');
