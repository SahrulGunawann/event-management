<?php


namespace Google\Service\RealTimeBidding;

class DownloadSizeEvidence extends \Google\Collection
{
  protected $collection_key = 'topUrlDownloadSizeBreakdowns';
  protected $topUrlDownloadSizeBreakdownsType = UrlDownloadSize::class;
  protected $topUrlDownloadSizeBreakdownsDataType = 'array';
  
  public $totalDownloadSizeKb;

  
  public function setTopUrlDownloadSizeBreakdowns($topUrlDownloadSizeBreakdowns)
  {
    $this->topUrlDownloadSizeBreakdowns = $topUrlDownloadSizeBreakdowns;
  }
  
  public function getTopUrlDownloadSizeBreakdowns()
  {
    return $this->topUrlDownloadSizeBreakdowns;
  }
  
  public function setTotalDownloadSizeKb($totalDownloadSizeKb)
  {
    $this->totalDownloadSizeKb = $totalDownloadSizeKb;
  }
  
  public function getTotalDownloadSizeKb()
  {
    return $this->totalDownloadSizeKb;
  }
}


class_alias(DownloadSizeEvidence::class, 'Google_Service_RealTimeBidding_DownloadSizeEvidence');
