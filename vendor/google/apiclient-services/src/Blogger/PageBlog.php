<?php


namespace Google\Service\Blogger;

class PageBlog extends \Google\Model
{
  
  public $id;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(PageBlog::class, 'Google_Service_Blogger_PageBlog');
