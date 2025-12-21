<?php


namespace Google\Service\TagManager;

class ListTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'template';
  
  public $nextPageToken;
  protected $templateType = CustomTemplate::class;
  protected $templateDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTemplate($template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
}


class_alias(ListTemplatesResponse::class, 'Google_Service_TagManager_ListTemplatesResponse');
