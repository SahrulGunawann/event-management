<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaRepoScan extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $cliVersion;
  
  public $localScanPath;
  
  public $name;
  
  public $resultsUri;
  protected $scmMetadataType = GoogleChecksRepoScanV1alphaScmMetadata::class;
  protected $scmMetadataDataType = '';
  protected $sourcesType = GoogleChecksRepoScanV1alphaSource::class;
  protected $sourcesDataType = 'array';

  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResultsUri($resultsUri)
  {
    $this->resultsUri = $resultsUri;
  }
  
  public function getResultsUri()
  {
    return $this->resultsUri;
  }
  
  public function setScmMetadata(GoogleChecksRepoScanV1alphaScmMetadata $scmMetadata)
  {
    $this->scmMetadata = $scmMetadata;
  }
  
  public function getScmMetadata()
  {
    return $this->scmMetadata;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(GoogleChecksRepoScanV1alphaRepoScan::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaRepoScan');
