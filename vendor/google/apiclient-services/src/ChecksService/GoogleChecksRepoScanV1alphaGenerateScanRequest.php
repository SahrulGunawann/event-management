<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaGenerateScanRequest extends \Google\Model
{
  protected $cliAnalysisType = GoogleChecksRepoScanV1alphaCliAnalysis::class;
  protected $cliAnalysisDataType = '';
  
  public $cliVersion;
  
  public $localScanPath;
  protected $scmMetadataType = GoogleChecksRepoScanV1alphaScmMetadata::class;
  protected $scmMetadataDataType = '';

  
  public function setCliAnalysis(GoogleChecksRepoScanV1alphaCliAnalysis $cliAnalysis)
  {
    $this->cliAnalysis = $cliAnalysis;
  }
  
  public function getCliAnalysis()
  {
    return $this->cliAnalysis;
  }
  
  public function setCliVersion($cliVersion)
  {
    $this->cliVersion = $cliVersion;
  }
  
  public function getCliVersion()
  {
    return $this->cliVersion;
  }
  
  public function setLocalScanPath($localScanPath)
  {
    $this->localScanPath = $localScanPath;
  }
  
  public function getLocalScanPath()
  {
    return $this->localScanPath;
  }
  
  public function setScmMetadata(GoogleChecksRepoScanV1alphaScmMetadata $scmMetadata)
  {
    $this->scmMetadata = $scmMetadata;
  }
  
  public function getScmMetadata()
  {
    return $this->scmMetadata;
  }
}


class_alias(GoogleChecksRepoScanV1alphaGenerateScanRequest::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaGenerateScanRequest');
