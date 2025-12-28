<?php


namespace Google\Service\BigtableAdmin;

class MaterializedView extends \Google\Model
{
  protected $clusterStatesType = GoogleBigtableAdminV2MaterializedViewClusterState::class;
  protected $clusterStatesDataType = 'map';
  
  public $deletionProtection;
  
  public $etag;
  
  public $name;
  
  public $query;

  
  public function setClusterStates($clusterStates)
  {
    $this->clusterStates = $clusterStates;
  }
  
  public function getClusterStates()
  {
    return $this->clusterStates;
  }
  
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


class_alias(MaterializedView::class, 'Google_Service_BigtableAdmin_MaterializedView');
