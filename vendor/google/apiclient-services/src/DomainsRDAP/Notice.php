<?php


namespace Google\Service\DomainsRDAP;

class Notice extends \Google\Collection
{
  protected $collection_key = 'links';
  
  public $description;
  protected $linksType = Link::class;
  protected $linksDataType = 'array';
  
  public $title;
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Notice::class, 'Google_Service_DomainsRDAP_Notice');
