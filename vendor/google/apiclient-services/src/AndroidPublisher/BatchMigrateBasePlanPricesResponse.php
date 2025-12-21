<?php


namespace Google\Service\AndroidPublisher;

class BatchMigrateBasePlanPricesResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = MigrateBasePlanPricesResponse::class;
  protected $responsesDataType = 'array';

  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
}


class_alias(BatchMigrateBasePlanPricesResponse::class, 'Google_Service_AndroidPublisher_BatchMigrateBasePlanPricesResponse');
