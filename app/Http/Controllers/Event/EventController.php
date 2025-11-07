<?php

namespace App\Http\Controllers\Event;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Service\ImageService;

class EventController extends Controller
{
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function index()
    {
        $events = Event::get();

        // if(!$events){
        //     return response()->json([
        //     'success' => false,
        //     'message' => 'nothing added yet',
        // ],404);
        // }


        return response()->json([
            'success' => true,
            'events' => EventResource::collection($events),
        ], 200);
    }

    public function show($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => "event not found",
            ], 404);
        }
        return response()->json([
            'success' => true,
            'event' => new EventResource($event),
        ], 200);
    }

    public function store(CreateEventRequest $requset)
    {
        try {
            //validation
            $requset->validated();

            //create
            $event = Event::create([
                "title" => $requset->title,
                "description" => $requset->description,
                "location" => $requset->location,
                "date" => $requset->date,
                "available_seats" => $requset->available_seats,
                "category_id" => $requset->category_id,
            ]);

            if ($requset->hasFile('images')) {
                foreach ($requset->file('images') as $file) {
                    $this->imageService->createFile($event, $file, 'event_images');
                }
            }

            //responce
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => "Bad Request",
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => "Date created successfully",
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(UpdateEventRequest $requset, $id)
    {

        try {
            //validation
            $requset->validated();

            //update
            $event = Event::find($id);

            //responce
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => "event not found",
                ], 404);
            }

            $event->update([
                "title" => $requset->title,
                "description" => $requset->description,
                "location" => $requset->location,
                "date" => $requset->date,
                "available_seats" => $requset->available_seats,
                "category_id" => $requset->category_id,
            ]);

            if ($requset->hasFile('images')) {
                foreach ($requset->file('images') as $file) {
                    $this->imageService->updateImage($event, $file, 'event_images');
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Date updated successfully",
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => "event not found",
            ], 404);
        }
        $this->imageService->deleteImage($event, 'event_images');
        $event->delete();

        return response()->json([
            'success' => true,
            'message' => "Data deleted successfully",
        ], 200);

    }
}
