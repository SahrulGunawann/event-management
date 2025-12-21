<?php


namespace Google\Service\Testing;

class AndroidVersion extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $apiLevel;
  
  public $codeName;
  protected $distributionType = Distribution::class;
  protected $distributionDataType = '';
  
  public $id;
  protected $releaseDateType = Date::class;
  protected $releaseDateDataType = '';
  
  public $tags;
  
  public $versionString;

  
  public function setApiLevel($apiLevel)
  {
    $this->apiLevel = $apiLevel;
  }
  
  public function getApiLevel()
  {
    return $this->apiLevel;
  }
  
  public function setCodeName($codeName)
  {
    $this->codeName = $codeName;
  }
  
  public function getCodeName()
  {
    return $this->codeName;
  }
  
  public function setDistribution(Distribution $distribution)
  {
    $this->distribution = $distribution;
  }
  
  public function getDistribution()
  {
    return $this->distribution;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setReleaseDate(Date $releaseDate)
  {
    $this->releaseDate = $releaseDate;
  }
  
  public function getReleaseDate()
  {
    return $this->releaseDate;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setVersionString($versionString)
  {
    $this->versionString = $versionString;
  }
  
  public function getVersionString()
  {
    return $this->versionString;
  }
}


class_alias(AndroidVersion::class, 'Google_Service_Testing_AndroidVersion');
