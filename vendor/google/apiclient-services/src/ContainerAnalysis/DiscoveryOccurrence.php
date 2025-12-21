<?php


namespace Google\Service\ContainerAnalysis;

class DiscoveryOccurrence extends \Google\Collection
{
  
  public const ANALYSIS_STATUS_ANALYSIS_STATUS_UNSPECIFIED = 'ANALYSIS_STATUS_UNSPECIFIED';
  
  public const ANALYSIS_STATUS_PENDING = 'PENDING';
  
  public const ANALYSIS_STATUS_SCANNING = 'SCANNING';
  
  public const ANALYSIS_STATUS_FINISHED_SUCCESS = 'FINISHED_SUCCESS';
  
  public const ANALYSIS_STATUS_COMPLETE = 'COMPLETE';
  
  public const ANALYSIS_STATUS_FINISHED_FAILED = 'FINISHED_FAILED';
  
  public const ANALYSIS_STATUS_FINISHED_UNSUPPORTED = 'FINISHED_UNSUPPORTED';
  
  public const CONTINUOUS_ANALYSIS_CONTINUOUS_ANALYSIS_UNSPECIFIED = 'CONTINUOUS_ANALYSIS_UNSPECIFIED';
  
  public const CONTINUOUS_ANALYSIS_ACTIVE = 'ACTIVE';
  
  public const CONTINUOUS_ANALYSIS_INACTIVE = 'INACTIVE';
  protected $collection_key = 'files';
  protected $analysisCompletedType = AnalysisCompleted::class;
  protected $analysisCompletedDataType = '';
  protected $analysisErrorType = Status::class;
  protected $analysisErrorDataType = 'array';
  
  public $analysisStatus;
  protected $analysisStatusErrorType = Status::class;
  protected $analysisStatusErrorDataType = '';
  
  public $archiveTime;
  
  public $continuousAnalysis;
  
  public $cpe;
  protected $filesType = ContaineranalysisFile::class;
  protected $filesDataType = 'array';
  
  public $lastScanTime;
  protected $sbomStatusType = SBOMStatus::class;
  protected $sbomStatusDataType = '';

  
  public function setAnalysisCompleted(AnalysisCompleted $analysisCompleted)
  {
    $this->analysisCompleted = $analysisCompleted;
  }
  
  public function getAnalysisCompleted()
  {
    return $this->analysisCompleted;
  }
  
  public function setAnalysisError($analysisError)
  {
    $this->analysisError = $analysisError;
  }
  
  public function getAnalysisError()
  {
    return $this->analysisError;
  }
  
  public function setAnalysisStatus($analysisStatus)
  {
    $this->analysisStatus = $analysisStatus;
  }
  
  public function getAnalysisStatus()
  {
    return $this->analysisStatus;
  }
  
  public function setAnalysisStatusError(Status $analysisStatusError)
  {
    $this->analysisStatusError = $analysisStatusError;
  }
  
  public function getAnalysisStatusError()
  {
    return $this->analysisStatusError;
  }
  
  public function setArchiveTime($archiveTime)
  {
    $this->archiveTime = $archiveTime;
  }
  
  public function getArchiveTime()
  {
    return $this->archiveTime;
  }
  
  public function setContinuousAnalysis($continuousAnalysis)
  {
    $this->continuousAnalysis = $continuousAnalysis;
  }
  
  public function getContinuousAnalysis()
  {
    return $this->continuousAnalysis;
  }
  
  public function setCpe($cpe)
  {
    $this->cpe = $cpe;
  }
  
  public function getCpe()
  {
    return $this->cpe;
  }
  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setLastScanTime($lastScanTime)
  {
    $this->lastScanTime = $lastScanTime;
  }
  
  public function getLastScanTime()
  {
    return $this->lastScanTime;
  }
  
  public function setSbomStatus(SBOMStatus $sbomStatus)
  {
    $this->sbomStatus = $sbomStatus;
  }
  
  public function getSbomStatus()
  {
    return $this->sbomStatus;
  }
}


class_alias(DiscoveryOccurrence::class, 'Google_Service_ContainerAnalysis_DiscoveryOccurrence');
