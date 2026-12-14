import TodoItem from './TodoItem';

export default function TodoList({ todos, onToggle, onDelete }) {
    // إذا كانت القائمة فارغة نعرض رسالة بسيطة
    if (todos.length === 0) {
        return <p>لا توجد مهام حالياً! </p>;
    }

    return (
        <ul>
            {todos.map((todo) => (
                <TodoItem
                    key={todo.id}
                    todo={todo}
                    onToggle={onToggle}
                    onDelete={onDelete}
                />
            ))}
        </ul>
    );
}
