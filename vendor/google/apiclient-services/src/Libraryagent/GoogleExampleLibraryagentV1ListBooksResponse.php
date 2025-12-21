<?php


namespace Google\Service\Libraryagent;

class GoogleExampleLibraryagentV1ListBooksResponse extends \Google\Collection
{
  protected $collection_key = 'books';
  protected $booksType = GoogleExampleLibraryagentV1Book::class;
  protected $booksDataType = 'array';
  
  public $nextPageToken;

  
  public function setBooks($books)
  {
    $this->books = $books;
  }
  
  public function getBooks()
  {
    return $this->books;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleExampleLibraryagentV1ListBooksResponse::class, 'Google_Service_Libraryagent_GoogleExampleLibraryagentV1ListBooksResponse');
