<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaOutputResult extends \Google\Collection
{
  protected $collection_key = 'gcsResult';
  protected $bigqueryResultType = GoogleCloudRetailV2alphaBigQueryOutputResult::class;
  protected $bigqueryResultDataType = 'array';
  protected $gcsResultType = GoogleCloudRetailV2alphaGcsOutputResult::class;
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


class_alias(GoogleCloudRetailV2alphaOutputResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaOutputResult');
