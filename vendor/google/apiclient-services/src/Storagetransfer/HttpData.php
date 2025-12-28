<?php


namespace Google\Service\Storagetransfer;

class HttpData extends \Google\Model
{
  
  public $listUrl;

  
  public function setListUrl($listUrl)
  {
    $this->listUrl = $listUrl;
  }
  
  public function getListUrl()
  {
    return $this->listUrl;
  }
}


class_alias(HttpData::class, 'Google_Service_Storagetransfer_HttpData');
