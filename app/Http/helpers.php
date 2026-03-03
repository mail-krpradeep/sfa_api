<?php

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

const DATE_FORMAT = 'd-m-Y';
const DATETIME_FORMAT = 'd-m-Y g:i A';
const ENCRYPTION_ENABLED = false;
const INVALID_DATE_RECORDS = [
    '0000-00-00',
    '01-01-1970',
    '1970-01-01',
    '0000-00-00 00:00:00',
    '01-01-1970',
    '1970-01-01',
];
if (!function_exists('formatDate')) {
    function formatDate($date, $format = null)
    {
        if (!$format)
            $format = DATE_FORMAT;
        if (in_array($date, INVALID_DATE_RECORDS) || (!$date))
            return '';
        return date($format, strtotime($date));
    }
}

if (!function_exists('formatDateTime')) {
    function formatDateTime($date, $format = null)
    {
        if (in_array($date, INVALID_DATE_RECORDS) || (!$date))
            return '';
        if (is_null($format)) {
            return date(DATETIME_FORMAT, strtotime($date));
        } else {
            return date($format, strtotime($date));
        }

    }
}

if (!function_exists('getFileUrl')) {
    function getFileUrl(?string $path): ?string
    {
        return $path ? url(Illuminate\Support\Facades\Storage::url($path)) : null;
    }
}


if (!function_exists('getUniqueToken')) {
    function getUniqueToken(): string
    {
        return bin2hex(random_bytes(32));
    }
}

if (!function_exists('generateOtp')) {
    function generateOtp(): string
    {
        return str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('createErrorLog')) {
    function createErrorLog($e = null)
    {
        // @todo
    }
}

if (!function_exists('createAPILog')) {
    function createAPILog($url = null, $data = null, $res = null): void
    {
        try {
            $serialized = serialize(json_decode(json_encode($data ?: secureRequestAll()), true));
            $serializedRes = $res ? serialize(json_decode(json_encode($res), true)) : null;
            \DB::table('api_logs')->insert([
                'url' => $url ?? request()->url(),
                'req' => $serialized,
                'res' => $serializedRes,
                'created_at' => date('Y-m-d H:i:s'),
                'token' => request()->header('Authorization'),
            ]);
        } catch (\Exception $e) {
            dd($e);
            createErrorLog($e);
        }
    }
}

if (!function_exists('masterCacheVersion')) {
    function masterCacheVersion(string $group): int
    {
        $key = 'masters:' . $group . ':version';
        $version = (int) Cache::get($key, 1);
        if ($version < 1) {
            $version = 1;
            Cache::forever($key, $version);
        }
        return $version;
    }
}

if (!function_exists('masterCacheKey')) {
    function masterCacheKey(string $group, array|string $suffix = ''): string
    {
        $version = masterCacheVersion($group);
        if (is_array($suffix)) {
            $suffix = array_filter($suffix, fn ($v) => $v !== null && $v !== '');
            ksort($suffix);
            $suffix = $suffix ? http_build_query($suffix) : '';
        }
        $suffix = $suffix ? ':' . $suffix : '';
        return 'masters:' . $group . ':v' . $version . $suffix;
    }
}

if (!function_exists('masterCacheRemember')) {
    function masterCacheRemember(string $group, array|string $suffix, callable $callback)
    {
        $key = masterCacheKey($group, $suffix);
        return Cache::rememberForever($key, $callback);
    }
}

if (!function_exists('masterCacheBump')) {
    function masterCacheBump(string $group): void
    {
        $key = 'masters:' . $group . ':version';
        $version = (int) Cache::get($key, 1);
        Cache::forever($key, $version + 1);
    }
}

if (!function_exists('successResponse')) {
    function successResponse(string $message, $data = [], int $status = 200, $returnObject = false): JsonResponse
    {

        if (blank($data) && $returnObject)
            $data = new stdClass;

        createAPILog(res: ['error' => false, 'message' => $message, 'data' => $data]);

        if (ENCRYPTION_ENABLED) {
            return response()->json([
                'error' => false,
                'message' => encrypt($message),
                'encrypted' => encrypt(json_encode([
                    'data' => $data
                ]))
            ], $status);
        }

        return response()->json([
            'error' => false,
            'message' => $message,
            'data' => $data
        ], $status);
    }
}

if (!function_exists('errorResponse')) {
    function errorResponse(string $message, $data = [], int $status = 200): JsonResponse
    {

        $data = blank($data) ? new StdClass() : $data;

        createAPILog(res: ['error' => true, 'message' => $message, 'data' => $data]);

        if (ENCRYPTION_ENABLED) {
            return response()->json([
                'error' => true,
                'message' => encrypt($message),
                'encrypted' => encrypt(json_encode([
                    'data' => $data
                ]))
            ], $status);
        }
        return response()->json([
            'error' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }
}

if (!function_exists('secureRequest')) {
    function secureRequest(string $key, $default = null)
    {
        if (!ENCRYPTION_ENABLED) {
            return request($key, $default);
        }
        $data = json_decode(decrypt(request('data', '{}')), true);
        return $data[$key] ?? $default;
    }
}

if (!function_exists('secureRequestOnly')) {
    function secureRequestOnly(array $keys): array
    {
        if (!ENCRYPTION_ENABLED) {
            return request()->only($keys);
        }
        $data = json_decode(decrypt(request('data', '{}')), true);
        return array_intersect_key($data, array_flip($keys));
    }
}

if (!function_exists('secureRequestAll')) {
    function secureRequestAll(): array
    {
        if (!ENCRYPTION_ENABLED) {
            return request()->all();
        }
        return json_decode(decrypt(request('data', '{}')), true);
    }
}

if (!function_exists('secureRequestValidate')) {
    function secureRequestValidate(array $rules, array $customMessages = [], array $customAttributes = []): string|bool
    {
        if (!ENCRYPTION_ENABLED) {
            return requestValidate($rules);
        }
        $attrs = secureRequestAll();
        $validation = validator($attrs, $rules, $customMessages, $customAttributes);
        return $validation->fails() ? (string) $validation->messages()?->first() : false;
    }
}

if (!function_exists('requestValidate')) {
    function requestValidate(array $rules): string|bool
    {
        $attrs = request()->all();
        $validation = validator($attrs, $rules);
        return $validation->fails() ? (string) $validation->messages()?->first() : false;
    }
}

if (!function_exists('getMasterLabel')) {
    function getMasterLabel($masterTag, $optionTag)
    {
        return \App\Models\Master::getMasterLabel($masterTag, $optionTag);
    }
}

if (!function_exists('getMasterTag')) {
    function getMasterTag($masterTag, $optionTitle)
    {
        return \App\Models\Master::getMasterTag($masterTag, $optionTitle);
    }
}

if (!function_exists('csvToArray')) {
    function csvToArray($file, $sep = ',')
    {

        $csv = array_map(
            function ($v) use ($sep) {
                return str_getcsv($v, $sep);
            },
            file($file)
        );

        foreach ($csv as &$row) {
            foreach ($row as &$field) {
                $field = trim($field);
            }
        }

        array_walk($csv, function (&$a) use ($csv) {
            $a = array_combine($csv[0], $a);
        });
        array_shift($csv);
        return $csv;
    }
}

if (!function_exists('filePut')) {
    function filePut($image, $filePath, $content = null)
    {

        if (blank($content))
            $content = file_get_contents($image);

        if (config('filesystems.default') == 'local') {
            $path = \Storage::disk('public')->put($filePath, $content, 'public');
        } else {
            $path = \Storage::disk()->put($filePath, $content);
        }

        if (config('filesystems.default') == 's3') {
            \Storage::disk()->setVisibility($path, 'public');
        }

        return $filePath;

    }
}
if (!function_exists('getDropdownArr')) {
    function getDropdownArr($masterTag, $format = 1, $array = [])
    {
        return \App\Models\Master::getDropdownArr($masterTag, $format, $array);
    }
}


if (!function_exists('calculateDuration')) {
    function calculateDuration($start, $end): string
    {

        $start = Carbon::parse($start);
        $end = Carbon::parse($end);

        $interval = $start->diffAsCarbonInterval($end);

        return (string) $interval->forHumans([
            'short' => false,
            'parts' => 2,
            'join' => true,
        ]);

    }
}

if (!function_exists('isSuperAdmin')) {
    function isSuperAdmin($params = [])
    {

        return (
            auth()->check() &&
            auth()->user()->type == \App\Models\User::SUPER_ADMIN
        );

    }
}

if (!function_exists('userHasChildUserCondition')) {
    function userHasChildUserCondition($params = [])
    {
        return (optional(auth()->user())->type != \App\Models\User::SUPER_ADMIN);
    }
}

if (!function_exists('resolveUserId')) {
    function resolveUserId(): int
    {
        return !userHasChildUserCondition()
            ? (secureRequest('user_id') ?? auth()->id())
            : auth()->id();
    }
}

if (!function_exists('resolveUser')) {
    function resolveUser(): User
    {
        $user = User::find(resolveUserId());
        if (blank($user))
            $user = User::findOrFail(auth()->id());
        return $user;
    }
}




if (!function_exists('getFileCategory')) {

    function getFileCategory(UploadedFile|string $file): string
    {

        $mime = null;

        if ($file instanceof UploadedFile) {
            $mime = $file->getClientMimeType();
        } elseif (is_string($file) && file_exists($file)) {
            $mime = mime_content_type($file);
        }

        if (!$mime) {
            return 'other';
        }

        return match (true) {
            str_starts_with($mime, 'image/') => 'image',
            str_starts_with($mime, 'video/') => 'video',
            str_starts_with($mime, 'audio/') => 'audio',
            $mime === 'application/pdf' => 'pdf',
            in_array($mime, [
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ]) => 'word',
            in_array($mime, [
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]) => 'excel',
            in_array($mime, [
                'application/vnd.ms-powerpoint',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            ]) => 'ppt',
            str_starts_with($mime, 'text/') => 'text',
            default => 'other',
        };

    }
}
