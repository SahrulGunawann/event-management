<?php


namespace Google\Service\Gmail;

class MessagePart extends \Google\Collection
{
  protected $collection_key = 'parts';
  protected $bodyType = MessagePartBody::class;
  protected $bodyDataType = '';
  
  public $filename;
  protected $headersType = MessagePartHeader::class;
  protected $headersDataType = 'array';
  
  public $mimeType;
  
  public $partId;
  protected $partsType = MessagePart::class;
  protected $partsDataType = 'array';

  
  public function setBody(MessagePartBody $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setPartId($partId)
  {
    $this->partId = $partId;
  }
  
  public function getPartId()
  {
    return $this->partId;
  }
  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
}


class_alias(MessagePart::class, 'Google_Service_Gmail_MessagePart');
