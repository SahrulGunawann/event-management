<?php


namespace Google\Service\Storage;

class BucketLifecycleRuleCondition extends \Google\Collection
{
  protected $collection_key = 'matchesSuffix';
  
  public $age;
  
  public $createdBefore;
  
  public $customTimeBefore;
  
  public $daysSinceCustomTime;
  
  public $daysSinceNoncurrentTime;
  
  public $isLive;
  
  public $matchesPattern;
  
  public $matchesPrefix;
  
  public $matchesStorageClass;
  
  public $matchesSuffix;
  
  public $noncurrentTimeBefore;
  
  public $numNewerVersions;

  
  public function setAge($age)
  {
    $this->age = $age;
  }
  
  public function getAge()
  {
    return $this->age;
  }
  
  public function setCreatedBefore($createdBefore)
  {
    $this->createdBefore = $createdBefore;
  }
  
  public function getCreatedBefore()
  {
    return $this->createdBefore;
  }
  
  public function setCustomTimeBefore($customTimeBefore)
  {
    $this->customTimeBefore = $customTimeBefore;
  }
  
  public function getCustomTimeBefore()
  {
    return $this->customTimeBefore;
  }
  
  public function setDaysSinceCustomTime($daysSinceCustomTime)
  {
    $this->daysSinceCustomTime = $daysSinceCustomTime;
  }
  
  public function getDaysSinceCustomTime()
  {
    return $this->daysSinceCustomTime;
  }
  
  public function setDaysSinceNoncurrentTime($daysSinceNoncurrentTime)
  {
    $this->daysSinceNoncurrentTime = $daysSinceNoncurrentTime;
  }
  
  public function getDaysSinceNoncurrentTime()
  {
    return $this->daysSinceNoncurrentTime;
  }
  
  public function setIsLive($isLive)
  {
    $this->isLive = $isLive;
  }
  
  public function getIsLive()
  {
    return $this->isLive;
  }
  
  public function setMatchesPattern($matchesPattern)
  {
    $this->matchesPattern = $matchesPattern;
  }
  
  public function getMatchesPattern()
  {
    return $this->matchesPattern;
  }
  
  public function setMatchesPrefix($matchesPrefix)
  {
    $this->matchesPrefix = $matchesPrefix;
  }
  
  public function getMatchesPrefix()
  {
    return $this->matchesPrefix;
  }
  
  public function setMatchesStorageClass($matchesStorageClass)
  {
    $this->matchesStorageClass = $matchesStorageClass;
  }
  
  public function getMatchesStorageClass()
  {
    return $this->matchesStorageClass;
  }
  
  public function setMatchesSuffix($matchesSuffix)
  {
    $this->matchesSuffix = $matchesSuffix;
  }
  
  public function getMatchesSuffix()
  {
    return $this->matchesSuffix;
  }
  
  public function setNoncurrentTimeBefore($noncurrentTimeBefore)
  {
    $this->noncurrentTimeBefore = $noncurrentTimeBefore;
  }
  
  public function getNoncurrentTimeBefore()
  {
    return $this->noncurrentTimeBefore;
  }
  
  public function setNumNewerVersions($numNewerVersions)
  {
    $this->numNewerVersions = $numNewerVersions;
  }
  
  public function getNumNewerVersions()
  {
    return $this->numNewerVersions;
  }
}


class_alias(BucketLifecycleRuleCondition::class, 'Google_Service_Storage_BucketLifecycleRuleCondition');
