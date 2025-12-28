<?php


namespace Google\Service\Libraryagent;

class GoogleExampleLibraryagentV1Book extends \Google\Model
{
  
  public $author;
  
  public $name;
  
  public $read;
  
  public $title;

  
  public function setAuthor($author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRead($read)
  {
    $this->read = $read;
  }
  
  public function getRead()
  {
    return $this->read;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleExampleLibraryagentV1Book::class, 'Google_Service_Libraryagent_GoogleExampleLibraryagentV1Book');
