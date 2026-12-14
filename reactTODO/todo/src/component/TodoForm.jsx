import {useState} from 'react';

export default function TodoForm({onAddTodo}) {
    const [text, setText] =useState('');
    function handleSubmit(e) {
        e.preventDefault();//منع اعادة تحميل الصفحة
        if(!text.trim()) return; //لو النص فاضي ما نضيفه
        onAddTodo(text); //بنبعت النص ل parent component .. app 
        setText(''); //بنفرغ النص بعد ما نضيف التودو
    }
    return(
        //بنستقبل الحدث من الفورم و بنمنع اعادة تحميل الصفحة
        <form onSubmit={handleSubmit}> 
            <input 
                type="text" 
                value={text} 
                onChange={(e) => setText(e.target.value)} //بنغير النص لما المستخدم يكتب
                placeholder="Add a new todo" 
            />
            <button type="submit">Add</button>
        </form>
    )
}