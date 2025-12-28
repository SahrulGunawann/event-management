<?php


namespace Google\Service\CloudTasks;

class HeaderOverride extends \Google\Model
{
  protected $headerType = Header::class;
  protected $headerDataType = '';

  
  public function setHeader(Header $header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
}


class_alias(HeaderOverride::class, 'Google_Service_CloudTasks_HeaderOverride');
