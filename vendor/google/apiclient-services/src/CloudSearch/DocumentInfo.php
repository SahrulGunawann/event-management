<?php


namespace Google\Service\CloudSearch;

class DocumentInfo extends \Google\Model
{
  protected $whiteboardInfoType = WhiteboardInfo::class;
  protected $whiteboardInfoDataType = '';

  
  public function setWhiteboardInfo(WhiteboardInfo $whiteboardInfo)
  {
    $this->whiteboardInfo = $whiteboardInfo;
  }
  
  public function getWhiteboardInfo()
  {
    return $this->whiteboardInfo;
  }
}


class_alias(DocumentInfo::class, 'Google_Service_CloudSearch_DocumentInfo');
