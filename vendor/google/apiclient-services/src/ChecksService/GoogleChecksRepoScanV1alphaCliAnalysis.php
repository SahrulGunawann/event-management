<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaCliAnalysis extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $codeScansType = GoogleChecksRepoScanV1alphaCodeScan::class;
  protected $codeScansDataType = 'array';
  protected $sourcesType = GoogleChecksRepoScanV1alphaSource::class;
  protected $sourcesDataType = 'array';

  
  public function setCodeScans($codeScans)
  {
    $this->codeScans = $codeScans;
  }
  
  public function getCodeScans()
  {
    return $this->codeScans;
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


class_alias(GoogleChecksRepoScanV1alphaCliAnalysis::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaCliAnalysis');
