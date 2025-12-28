<?php


namespace Google\Service\GameServices;

class GameServerClusterConnectionInfo extends \Google\Model
{
  protected $gkeClusterReferenceType = GkeClusterReference::class;
  protected $gkeClusterReferenceDataType = '';
  
  public $namespace;

  
  public function setGkeClusterReference(GkeClusterReference $gkeClusterReference)
  {
    $this->gkeClusterReference = $gkeClusterReference;
  }
  
  public function getGkeClusterReference()
  {
    return $this->gkeClusterReference;
  }
  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
}


class_alias(GameServerClusterConnectionInfo::class, 'Google_Service_GameServices_GameServerClusterConnectionInfo');
