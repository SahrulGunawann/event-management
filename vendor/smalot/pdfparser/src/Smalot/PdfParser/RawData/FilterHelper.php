<?php



namespace Smalot\PdfParser\RawData;

use Smalot\PdfParser\Exception\NotImplementedException;

class FilterHelper
{
    protected $availableFilters = ['ASCIIHexDecode', 'ASCII85Decode', 'LZWDecode', 'FlateDecode', 'RunLengthDecode'];

    
    public function decodeFilter(string $filter, string $data, int $decodeMemoryLimit = 0): string
    {
        switch ($filter) {
            case 'ASCIIHexDecode':
                return $this->decodeFilterASCIIHexDecode($data);

            case 'ASCII85Decode':
                return $this->decodeFilterASCII85Decode($data);

            case 'LZWDecode':
                return $this->decodeFilterLZWDecode($data);

            case 'FlateDecode':
                return $this->decodeFilterFlateDecode($data, $decodeMemoryLimit);

            case 'RunLengthDecode':
                return $this->decodeFilterRunLengthDecode($data);

            case 'CCITTFaxDecode':
                throw new NotImplementedException('Decode CCITTFaxDecode not implemented yet.');
            case 'JBIG2Decode':
                throw new NotImplementedException('Decode JBIG2Decode not implemented yet.');
            case 'DCTDecode':
                throw new NotImplementedException('Decode DCTDecode not implemented yet.');
            case 'JPXDecode':
                throw new NotImplementedException('Decode JPXDecode not implemented yet.');
            case 'Crypt':
                throw new NotImplementedException('Decode Crypt not implemented yet.');
            default:
                return $data;
        }
    }

    
    protected function decodeFilterASCIIHexDecode(string $data): string
    {
        
        $data = preg_replace('/[\s]/', '', $data);
        
        $eod = strpos($data, '>');
        if (false !== $eod) {
            
            $data = substr($data, 0, $eod);
            $eod = true;
        }
        
        $data_length = \strlen($data);
        if (0 != ($data_length % 2)) {
            
            if ($eod) {
                
                $data = substr($data, 0, -1).'0'.substr($data, -1);
            } else {
                throw new \Exception('decodeFilterASCIIHexDecode: invalid code');
            }
        }
        
        if (preg_match('/[^a-fA-F\d]/', $data) > 0) {
            throw new \Exception('decodeFilterASCIIHexDecode: invalid code');
        }
        
        $decoded = pack('H*', $data);

        return $decoded;
    }

    
    protected function decodeFilterASCII85Decode(string $data): string
    {
        
        $decoded = '';
        
        $data = preg_replace('/[\s]/', '', $data);
        
        if (0 === strpos($data, '<~')) {
            
            $data = substr($data, 2);
        }
        
        $eod = strpos($data, '~>');
        if (\strlen($data) - 2 === $eod) {
            
            $data = substr($data, 0, $eod);
        }
        
        $data_length = \strlen($data);
        
        if (preg_match('/[^\x21-\x75,\x74]/', $data) > 0) {
            throw new \Exception('decodeFilterASCII85Decode: invalid code');
        }
        
        $zseq = \chr(0).\chr(0).\chr(0).\chr(0);
        
        $group_pos = 0;
        $tuple = 0;
        $pow85 = [85 * 85 * 85 * 85, 85 * 85 * 85, 85 * 85, 85, 1];

        
        for ($i = 0; $i < $data_length; ++$i) {
            
            $char = \ord($data[$i]);
            if (122 == $char) { 
                if (0 == $group_pos) {
                    $decoded .= $zseq;
                } else {
                    throw new \Exception('decodeFilterASCII85Decode: invalid code');
                }
            } else {
                
                $tuple += (($char - 33) * $pow85[$group_pos]);
                if (4 == $group_pos) {
                    
                    
                    
                    
                    if (255 < $tuple >> 8) {
                        $chr8Part = \chr(($tuple >> 8) % 256);
                    } else {
                        $chr8Part = \chr($tuple >> 8);
                    }

                    if (255 < $tuple >> 16) {
                        $chr16Part = \chr(($tuple >> 16) % 256);
                    } else {
                        $chr16Part = \chr($tuple >> 16);
                    }

                    if (255 < $tuple >> 24) {
                        $chr24Part = \chr(($tuple >> 24) % 256);
                    } else {
                        $chr24Part = \chr($tuple >> 24);
                    }

                    if (255 < $tuple) {
                        $chrTuple = \chr($tuple % 256);
                    } else {
                        $chrTuple = \chr($tuple);
                    }

                    $decoded .= $chr24Part . $chr16Part . $chr8Part . $chrTuple;
                    $tuple = 0;
                    $group_pos = 0;
                } else {
                    ++$group_pos;
                }
            }
        }
        if ($group_pos > 1) {
            $tuple += $pow85[$group_pos - 1];
        }
        
        switch ($group_pos) {
            case 4:
                $decoded .= \chr($tuple >> 24).\chr($tuple >> 16).\chr($tuple >> 8);
                break;

            case 3:
                $decoded .= \chr($tuple >> 24).\chr($tuple >> 16);
                break;

            case 2:
                $decoded .= \chr($tuple >> 24);
                break;

            case 1:
                throw new \Exception('decodeFilterASCII85Decode: invalid code');
        }

        return $decoded;
    }

    
    protected function decodeFilterFlateDecode(string $data, int $decodeMemoryLimit): ?string
    {
        
        
        
        $decoded = @gzuncompress($data, $decodeMemoryLimit);

        if (false === $decoded) {
            
            
            
            
            $ztmp = tmpfile();
            if (false != $ztmp) {
                fwrite($ztmp, "\x1f\x8b\x08\x00\x00\x00\x00\x00".$data);
                $file = stream_get_meta_data($ztmp)['uri'];
                if (0 === $decodeMemoryLimit) {
                    $decoded = file_get_contents('compress.zlib://'.$file);
                } else {
                    $decoded = file_get_contents('compress.zlib://'.$file, false, null, 0, $decodeMemoryLimit);
                }
                fclose($ztmp);
            }
        }

        if (false === \is_string($decoded) || '' === $decoded) {
            
            throw new \Exception('decodeFilterFlateDecode: invalid data');
        }

        return $decoded;
    }

    
    protected function decodeFilterLZWDecode(string $data): string
    {
        
        $decoded = '';
        
        $data_length = \strlen($data);
        
        $bitstring = '';
        for ($i = 0; $i < $data_length; ++$i) {
            $bitstring .= \sprintf('%08b', \ord($data[$i]));
        }
        
        $data_length = \strlen($bitstring);
        
        $bitlen = 9;
        
        $dix = 258;
        
        $dictionary = [];
        for ($i = 0; $i < 256; ++$i) {
            $dictionary[$i] = \chr($i);
        }
        
        $prev_index = 0;
        
        while (($data_length > 0) && (257 != ($index = bindec(substr($bitstring, 0, $bitlen))))) {
            
            $bitstring = substr($bitstring, $bitlen);
            
            $data_length -= $bitlen;
            if (256 == $index) { 
                
                $bitlen = 9;
                
                $dix = 258;
                $prev_index = 256;
                
                $dictionary = [];
                for ($i = 0; $i < 256; ++$i) {
                    $dictionary[$i] = \chr($i);
                }
            } elseif (256 == $prev_index) {
                
                $decoded .= $dictionary[$index];
                $prev_index = $index;
            } else {
                
                if ($index < $dix) {
                    
                    $decoded .= $dictionary[$index];
                    $dic_val = $dictionary[$prev_index].$dictionary[$index][0];
                    
                    $prev_index = $index;
                } else {
                    
                    $dic_val = $dictionary[$prev_index].$dictionary[$prev_index][0];
                    $decoded .= $dic_val;
                }
                
                $dictionary[$dix] = $dic_val;
                ++$dix;
                
                if (2047 == $dix) {
                    $bitlen = 12;
                } elseif (1023 == $dix) {
                    $bitlen = 11;
                } elseif (511 == $dix) {
                    $bitlen = 10;
                }
            }
        }

        return $decoded;
    }

    
    protected function decodeFilterRunLengthDecode(string $data): string
    {
        
        $decoded = '';
        
        $data_length = \strlen($data);
        $i = 0;
        while ($i < $data_length) {
            
            $byte = \ord($data[$i]);
            if (128 == $byte) {
                
                break;
            } elseif ($byte < 128) {
                
                
                $decoded .= substr($data, $i + 1, $byte + 1);
                
                $i += ($byte + 2);
            } else {
                
                
                $decoded .= str_repeat($data[$i + 1], 257 - $byte);
                
                $i += 2;
            }
        }

        return $decoded;
    }

    
    public function getAvailableFilters(): array
    {
        return $this->availableFilters;
    }
}
