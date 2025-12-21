<?php


namespace Google\Service\Eventarc;

class ProjectSubscriptions extends \Google\Collection
{
  protected $collection_key = 'list';
  
  public $list;

  
  public function setList($list)
  {
    $this->list = $list;
  }
  
  public function getList()
  {
    return $this->list;
  }
}


class_alias(ProjectSubscriptions::class, 'Google_Service_Eventarc_ProjectSubscriptions');
