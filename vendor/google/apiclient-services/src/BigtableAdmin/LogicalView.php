<?php


namespace Google\Service\BigtableAdmin;

class LogicalView extends \Google\Model
{
  
  public $deletionProtection;
  
  public $etag;
  
  public $name;
  
  public $query;

  
  public function setDeletionProtection($deletionProtection)
  {
    $this->deletionProtection = $deletionProtection;
  }
  
  public function getDeletionProtection()
  {
    return $this->deletionProtection;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(LogicalView::class, 'Google_Service_BigtableAdmin_LogicalView');
