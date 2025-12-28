<?php


namespace Google\Service\Monitoring;

class Documentation extends \Google\Collection
{
  protected $collection_key = 'links';
  
  public $content;
  protected $linksType = Link::class;
  protected $linksDataType = 'array';
  
  public $mimeType;
  
  public $subject;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
}


class_alias(Documentation::class, 'Google_Service_Monitoring_Documentation');
