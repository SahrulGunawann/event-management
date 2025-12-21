<?php


namespace Google\Service\AlertCenter;

class AppMakerSqlSetupNotification extends \Google\Collection
{
  protected $collection_key = 'requestInfo';
  protected $requestInfoType = RequestInfo::class;
  protected $requestInfoDataType = 'array';

  
  public function setRequestInfo($requestInfo)
  {
    $this->requestInfo = $requestInfo;
  }
  
  public function getRequestInfo()
  {
    return $this->requestInfo;
  }
}


class_alias(AppMakerSqlSetupNotification::class, 'Google_Service_AlertCenter_AppMakerSqlSetupNotification');
