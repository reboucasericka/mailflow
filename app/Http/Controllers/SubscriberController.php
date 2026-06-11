<?php

namespace App\Http\Controllers;

use App\Models\EmailList;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Subscriber;
use Illuminate\Validation\Rule;

class SubscriberController extends Controller
{
    public function index(EmailList $emailList)
    {
        $search = request()->search;
        $show_trash = request()->get('show_trash', false);

        return view('subscriber.index', [
            'emailList' => $emailList, //traz o email list relacionado ao subscriber
            'subscribers' => $emailList->subscribers() //traz os subscribers relacionados ao email list
            ->when($show_trash, fn (Builder $query) => $query->withTrashed())
            ->with('emailList') //traz o email list relacionado ao subscriber
            ->when($search, fn (Builder $query) => $query->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%"))
                    ->orwhere('id', '=', $search)
            ->paginate(15),

            'search' => $search,
            'show_trash' => $show_trash,
        ]);
    }



    public function create(EmailList $emailList)
    {
        return view('subscriber.create', compact('emailList'));
    }



    public function store(EmailList $emailList)
    {
        $data = request()->validate([

            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('subscribers')->where('email_list_id', $emailList->id)],

        ]);

        $emailList->subscribers()->create($data);

        return to_route('subscribers.index', $emailList)->with('message', __('Subscriber created successfully!'));
    }


    public function destroy(mixed $list, Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('message', __('Subscriber deleted from the list!'));
    }
}
