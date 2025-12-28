<?php


namespace Google\Service\PeopleService;

class BatchUpdateContactsResponse extends \Google\Model
{
  protected $updateResultType = PersonResponse::class;
  protected $updateResultDataType = 'map';

  
  public function setUpdateResult($updateResult)
  {
    $this->updateResult = $updateResult;
  }
  
  public function getUpdateResult()
  {
    return $this->updateResult;
  }
}


class_alias(BatchUpdateContactsResponse::class, 'Google_Service_PeopleService_BatchUpdateContactsResponse');
