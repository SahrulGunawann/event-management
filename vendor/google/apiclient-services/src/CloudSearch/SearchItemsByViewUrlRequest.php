<?php


namespace Google\Service\CloudSearch;

class SearchItemsByViewUrlRequest extends \Google\Model
{
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';
  
  public $pageToken;
  
  public $viewUrl;

  
  public function setDebugOptions(DebugOptions $debugOptions)
  {
    $this->debugOptions = $debugOptions;
  }
  
  public function getDebugOptions()
  {
    return $this->debugOptions;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setViewUrl($viewUrl)
  {
    $this->viewUrl = $viewUrl;
  }
  
  public function getViewUrl()
  {
    return $this->viewUrl;
  }
}


class_alias(SearchItemsByViewUrlRequest::class, 'Google_Service_CloudSearch_SearchItemsByViewUrlRequest');
