<?php


namespace Google\Service\ContainerAnalysis;

class BatchCreateOccurrencesResponse extends \Google\Collection
{
  protected $collection_key = 'occurrences';
  protected $occurrencesType = Occurrence::class;
  protected $occurrencesDataType = 'array';

  
  public function setOccurrences($occurrences)
  {
    $this->occurrences = $occurrences;
  }
  
  public function getOccurrences()
  {
    return $this->occurrences;
  }
}


class_alias(BatchCreateOccurrencesResponse::class, 'Google_Service_ContainerAnalysis_BatchCreateOccurrencesResponse');
