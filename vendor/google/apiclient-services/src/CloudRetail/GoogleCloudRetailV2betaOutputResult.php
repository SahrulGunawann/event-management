<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2betaOutputResult extends \Google\Collection
{
  protected $collection_key = 'gcsResult';
  protected $bigqueryResultType = GoogleCloudRetailV2betaBigQueryOutputResult::class;
  protected $bigqueryResultDataType = 'array';
  protected $gcsResultType = GoogleCloudRetailV2betaGcsOutputResult::class;
  protected $gcsResultDataType = 'array';

  
  public function setBigqueryResult($bigqueryResult)
  {
    $this->bigqueryResult = $bigqueryResult;
  }
  
  public function getBigqueryResult()
  {
    return $this->bigqueryResult;
  }
  
  public function setGcsResult($gcsResult)
  {
    $this->gcsResult = $gcsResult;
  }
  
  public function getGcsResult()
  {
    return $this->gcsResult;
  }
}


class_alias(GoogleCloudRetailV2betaOutputResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2betaOutputResult');
