<?php


namespace Google\Service\Walletobjects;

class ImageUri extends \Google\Model
{
  
  public $description;
  protected $localizedDescriptionType = LocalizedString::class;
  protected $localizedDescriptionDataType = '';
  
  public $uri;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLocalizedDescription(LocalizedString $localizedDescription)
  {
    $this->localizedDescription = $localizedDescription;
  }
  
  public function getLocalizedDescription()
  {
    return $this->localizedDescription;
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


class_alias(ImageUri::class, 'Google_Service_Walletobjects_ImageUri');
