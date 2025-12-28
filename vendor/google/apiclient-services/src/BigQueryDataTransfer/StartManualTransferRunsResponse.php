<?php


namespace Google\Service\BigQueryDataTransfer;

class StartManualTransferRunsResponse extends \Google\Collection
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


class_alias(StartManualTransferRunsResponse::class, 'Google_Service_BigQueryDataTransfer_StartManualTransferRunsResponse');
