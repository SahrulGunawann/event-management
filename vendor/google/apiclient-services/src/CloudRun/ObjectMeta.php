<?php


namespace Google\Service\CloudRun;

class ObjectMeta extends \Google\Collection
{
  protected $collection_key = 'ownerReferences';
  
  public $annotations;
  
  public $clusterName;
  
  public $creationTimestamp;
  
  public $deletionGracePeriodSeconds;
  
  public $deletionTimestamp;
  
  public $finalizers;
  
  public $generateName;
  
  public $generation;
  
  public $labels;
  
  public $name;
  
  public $namespace;
  protected $ownerReferencesType = OwnerReference::class;
  protected $ownerReferencesDataType = 'array';
  
  public $resourceVersion;
  
  public $selfLink;
  
  public $uid;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDeletionGracePeriodSeconds($deletionGracePeriodSeconds)
  {
    $this->deletionGracePeriodSeconds = $deletionGracePeriodSeconds;
  }
  
  public function getDeletionGracePeriodSeconds()
  {
    return $this->deletionGracePeriodSeconds;
  }
  
  public function setDeletionTimestamp($deletionTimestamp)
  {
    $this->deletionTimestamp = $deletionTimestamp;
  }
  
  public function getDeletionTimestamp()
  {
    return $this->deletionTimestamp;
  }
  
  public function setFinalizers($finalizers)
  {
    $this->finalizers = $finalizers;
  }
  
  public function getFinalizers()
  {
    return $this->finalizers;
  }
  
  public function setGenerateName($generateName)
  {
    $this->generateName = $generateName;
  }
  
  public function getGenerateName()
  {
    return $this->generateName;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
  
  public function setOwnerReferences($ownerReferences)
  {
    $this->ownerReferences = $ownerReferences;
  }
  
  public function getOwnerReferences()
  {
    return $this->ownerReferences;
  }
  
  public function setResourceVersion($resourceVersion)
  {
    $this->resourceVersion = $resourceVersion;
  }
  
  public function getResourceVersion()
  {
    return $this->resourceVersion;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(ObjectMeta::class, 'Google_Service_CloudRun_ObjectMeta');
