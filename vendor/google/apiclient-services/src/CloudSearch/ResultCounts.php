<?php


namespace Google\Service\CloudSearch;

class ResultCounts extends \Google\Collection
{
  protected $collection_key = 'sourceResultCounts';
  protected $sourceResultCountsType = SourceResultCount::class;
  protected $sourceResultCountsDataType = 'array';

  
  public function setSourceResultCounts($sourceResultCounts)
  {
    $this->sourceResultCounts = $sourceResultCounts;
  }
  
  public function getSourceResultCounts()
  {
    return $this->sourceResultCounts;
  }
}


class_alias(ResultCounts::class, 'Google_Service_CloudSearch_ResultCounts');
