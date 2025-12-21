<?php


namespace Google\Service\CustomSearchAPI;

class SearchUrl extends \Google\Model
{
  
  public $template;
  
  public $type;

  
  public function setTemplate($template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SearchUrl::class, 'Google_Service_CustomSearchAPI_SearchUrl');
