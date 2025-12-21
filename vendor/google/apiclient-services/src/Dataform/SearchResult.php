<?php


namespace Google\Service\Dataform;

class SearchResult extends \Google\Model
{
  protected $directoryType = DirectorySearchResult::class;
  protected $directoryDataType = '';
  protected $fileType = FileSearchResult::class;
  protected $fileDataType = '';

  
  public function setDirectory(DirectorySearchResult $directory)
  {
    $this->directory = $directory;
  }
  
  public function getDirectory()
  {
    return $this->directory;
  }
  
  public function setFile(FileSearchResult $file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
}


class_alias(SearchResult::class, 'Google_Service_Dataform_SearchResult');
