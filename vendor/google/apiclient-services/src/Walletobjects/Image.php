<?php


namespace Google\Service\Walletobjects;

class Image extends \Google\Model
{
  protected $contentDescriptionType = LocalizedString::class;
  protected $contentDescriptionDataType = '';
  
  public $kind;
  
  public $privateImageId;
  protected $sourceUriType = ImageUri::class;
  protected $sourceUriDataType = '';

  
  public function setContentDescription(LocalizedString $contentDescription)
  {
    $this->contentDescription = $contentDescription;
  }
  
  public function getContentDescription()
  {
    return $this->contentDescription;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPrivateImageId($privateImageId)
  {
    $this->privateImageId = $privateImageId;
  }
  
  public function getPrivateImageId()
  {
    return $this->privateImageId;
  }
  
  public function setSourceUri(ImageUri $sourceUri)
  {
    $this->sourceUri = $sourceUri;
  }
  
  public function getSourceUri()
  {
    return $this->sourceUri;
  }
}


class_alias(Image::class, 'Google_Service_Walletobjects_Image');
