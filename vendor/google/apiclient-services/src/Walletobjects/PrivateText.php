<?php


namespace Google\Service\Walletobjects;

class PrivateText extends \Google\Model
{
  protected $bodyType = LocalizedString::class;
  protected $bodyDataType = '';
  protected $headerType = LocalizedString::class;
  protected $headerDataType = '';

  
  public function setBody(LocalizedString $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setHeader(LocalizedString $header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
}


class_alias(PrivateText::class, 'Google_Service_Walletobjects_PrivateText');
