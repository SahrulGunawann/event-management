<?php


namespace Google\Service\Walletobjects;

class UploadPrivateDataRequest extends \Google\Model
{
  
  public $issuerId;
  protected $textType = PrivateText::class;
  protected $textDataType = '';
  protected $uriType = PrivateUri::class;
  protected $uriDataType = '';

  
  public function setIssuerId($issuerId)
  {
    $this->issuerId = $issuerId;
  }
  
  public function getIssuerId()
  {
    return $this->issuerId;
  }
  
  public function setText(PrivateText $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setUri(PrivateUri $uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(UploadPrivateDataRequest::class, 'Google_Service_Walletobjects_UploadPrivateDataRequest');
