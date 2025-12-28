<?php


namespace Google\Service\Walletobjects;

class TextModuleData extends \Google\Model
{
  
  public $body;
  
  public $header;
  
  public $id;
  protected $localizedBodyType = LocalizedString::class;
  protected $localizedBodyDataType = '';
  protected $localizedHeaderType = LocalizedString::class;
  protected $localizedHeaderDataType = '';

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLocalizedBody(LocalizedString $localizedBody)
  {
    $this->localizedBody = $localizedBody;
  }
  
  public function getLocalizedBody()
  {
    return $this->localizedBody;
  }
  
  public function setLocalizedHeader(LocalizedString $localizedHeader)
  {
    $this->localizedHeader = $localizedHeader;
  }
  
  public function getLocalizedHeader()
  {
    return $this->localizedHeader;
  }
}


class_alias(TextModuleData::class, 'Google_Service_Walletobjects_TextModuleData');
