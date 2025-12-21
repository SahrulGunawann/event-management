<?php


namespace Google\Service\Sheets;

class CancelDataSourceRefreshResponse extends \Google\Collection
{
  protected $collection_key = 'statuses';
  protected $statusesType = CancelDataSourceRefreshStatus::class;
  protected $statusesDataType = 'array';

  
  public function setStatuses($statuses)
  {
    $this->statuses = $statuses;
  }
  
  public function getStatuses()
  {
    return $this->statuses;
  }
}


class_alias(CancelDataSourceRefreshResponse::class, 'Google_Service_Sheets_CancelDataSourceRefreshResponse');
