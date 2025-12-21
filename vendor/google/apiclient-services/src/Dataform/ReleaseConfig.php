<?php


namespace Google\Service\Dataform;

class ReleaseConfig extends \Google\Collection
{
  protected $collection_key = 'recentScheduledReleaseRecords';
  protected $codeCompilationConfigType = CodeCompilationConfig::class;
  protected $codeCompilationConfigDataType = '';
  
  public $cronSchedule;
  
  public $disabled;
  
  public $gitCommitish;
  
  public $internalMetadata;
  
  public $name;
  protected $recentScheduledReleaseRecordsType = ScheduledReleaseRecord::class;
  protected $recentScheduledReleaseRecordsDataType = 'array';
  
  public $releaseCompilationResult;
  
  public $timeZone;

  
  public function setCodeCompilationConfig(CodeCompilationConfig $codeCompilationConfig)
  {
    $this->codeCompilationConfig = $codeCompilationConfig;
  }
  
  public function getCodeCompilationConfig()
  {
    return $this->codeCompilationConfig;
  }
  
  public function setCronSchedule($cronSchedule)
  {
    $this->cronSchedule = $cronSchedule;
  }
  
  public function getCronSchedule()
  {
    return $this->cronSchedule;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setGitCommitish($gitCommitish)
  {
    $this->gitCommitish = $gitCommitish;
  }
  
  public function getGitCommitish()
  {
    return $this->gitCommitish;
  }
  
  public function setInternalMetadata($internalMetadata)
  {
    $this->internalMetadata = $internalMetadata;
  }
  
  public function getInternalMetadata()
  {
    return $this->internalMetadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecentScheduledReleaseRecords($recentScheduledReleaseRecords)
  {
    $this->recentScheduledReleaseRecords = $recentScheduledReleaseRecords;
  }
  
  public function getRecentScheduledReleaseRecords()
  {
    return $this->recentScheduledReleaseRecords;
  }
  
  public function setReleaseCompilationResult($releaseCompilationResult)
  {
    $this->releaseCompilationResult = $releaseCompilationResult;
  }
  
  public function getReleaseCompilationResult()
  {
    return $this->releaseCompilationResult;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(ReleaseConfig::class, 'Google_Service_Dataform_ReleaseConfig');
