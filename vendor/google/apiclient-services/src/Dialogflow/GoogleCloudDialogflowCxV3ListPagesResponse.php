<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListPagesResponse extends \Google\Collection
{
  protected $collection_key = 'pages';
  
  public $nextPageToken;
  protected $pagesType = GoogleCloudDialogflowCxV3Page::class;
  protected $pagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPages($pages)
  {
    $this->pages = $pages;
  }
  
  public function getPages()
  {
    return $this->pages;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListPagesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListPagesResponse');
