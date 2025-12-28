<?php


namespace Google\Service\BigQueryDataTransfer;

class ScheduleTransferRunsResponse extends \Google\Collection
{
  protected $collection_key = 'runs';
  protected $runsType = TransferRun::class;
  protected $runsDataType = 'array';

  
  public function setRuns($runs)
  {
    $this->runs = $runs;
  }
  
  public function getRuns()
  {
    return $this->runs;
  }
}


class_alias(ScheduleTransferRunsResponse::class, 'Google_Service_BigQueryDataTransfer_ScheduleTransferRunsResponse');
