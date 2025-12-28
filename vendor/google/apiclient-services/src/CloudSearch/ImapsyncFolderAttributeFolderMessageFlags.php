<?php


namespace Google\Service\CloudSearch;

class ImapsyncFolderAttributeFolderMessageFlags extends \Google\Model
{
  
  public $flagged;
  
  public $seen;

  
  public function setFlagged($flagged)
  {
    $this->flagged = $flagged;
  }
  
  public function getFlagged()
  {
    return $this->flagged;
  }
  
  public function setSeen($seen)
  {
    $this->seen = $seen;
  }
  
  public function getSeen()
  {
    return $this->seen;
  }
}


class_alias(ImapsyncFolderAttributeFolderMessageFlags::class, 'Google_Service_CloudSearch_ImapsyncFolderAttributeFolderMessageFlags');
