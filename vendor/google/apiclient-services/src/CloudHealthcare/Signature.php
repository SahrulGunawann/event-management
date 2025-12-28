<?php


namespace Google\Service\CloudHealthcare;

class Signature extends \Google\Model
{
  protected $imageType = Image::class;
  protected $imageDataType = '';
  
  public $metadata;
  
  public $signatureTime;
  
  public $userId;

  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSignatureTime($signatureTime)
  {
    $this->signatureTime = $signatureTime;
  }
  
  public function getSignatureTime()
  {
    return $this->signatureTime;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(Signature::class, 'Google_Service_CloudHealthcare_Signature');
