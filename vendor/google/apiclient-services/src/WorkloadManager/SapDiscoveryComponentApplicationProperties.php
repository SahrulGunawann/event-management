<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryComponentApplicationProperties extends \Google\Model
{
  
  public const APPLICATION_TYPE_APPLICATION_TYPE_UNSPECIFIED = 'APPLICATION_TYPE_UNSPECIFIED';
  
  public const APPLICATION_TYPE_NETWEAVER = 'NETWEAVER';
  
  public const APPLICATION_TYPE_NETWEAVER_ABAP = 'NETWEAVER_ABAP';
  
  public const APPLICATION_TYPE_NETWEAVER_JAVA = 'NETWEAVER_JAVA';
  
  public $abap;
  
  public $appInstanceNumber;
  
  public $applicationType;
  
  public $ascsInstanceNumber;
  
  public $ascsUri;
  
  public $ersInstanceNumber;
  
  public $kernelVersion;
  
  public $nfsUri;

  
  public function setAbap($abap)
  {
    $this->abap = $abap;
  }
  
  public function getAbap()
  {
    return $this->abap;
  }
  
  public function setAppInstanceNumber($appInstanceNumber)
  {
    $this->appInstanceNumber = $appInstanceNumber;
  }
  
  public function getAppInstanceNumber()
  {
    return $this->appInstanceNumber;
  }
  
  public function setApplicationType($applicationType)
  {
    $this->applicationType = $applicationType;
  }
  
  public function getApplicationType()
  {
    return $this->applicationType;
  }
  
  public function setAscsInstanceNumber($ascsInstanceNumber)
  {
    $this->ascsInstanceNumber = $ascsInstanceNumber;
  }
  
  public function getAscsInstanceNumber()
  {
    return $this->ascsInstanceNumber;
  }
  
  public function setAscsUri($ascsUri)
  {
    $this->ascsUri = $ascsUri;
  }
  
  public function getAscsUri()
  {
    return $this->ascsUri;
  }
  
  public function setErsInstanceNumber($ersInstanceNumber)
  {
    $this->ersInstanceNumber = $ersInstanceNumber;
  }
  
  public function getErsInstanceNumber()
  {
    return $this->ersInstanceNumber;
  }
  
  public function setKernelVersion($kernelVersion)
  {
    $this->kernelVersion = $kernelVersion;
  }
  
  public function getKernelVersion()
  {
    return $this->kernelVersion;
  }
  
  public function setNfsUri($nfsUri)
  {
    $this->nfsUri = $nfsUri;
  }
  
  public function getNfsUri()
  {
    return $this->nfsUri;
  }
}


class_alias(SapDiscoveryComponentApplicationProperties::class, 'Google_Service_WorkloadManager_SapDiscoveryComponentApplicationProperties');
